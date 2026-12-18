<?php

declare(strict_types=1);

namespace App\Security;

use App\DTO\Auth\UserDto;
use App\Exception\RepositoryException;
use App\Exception\ServiceException;
use App\Repository\AuthRepository;
use RuntimeException;

class Authenticator
{
    public function __construct(
        public AuthRepository $authRepository,
        private readonly \Closure $createRateLimiter,
    )
    {
    }

    /**
     * @throws ServiceException
     */
    public function authenticate(string $login, string $password, ?string $ip): UserDto
    {
        try {
            if($ip === null) {
                throw new ServiceException('Logowanie jest chwilowo niedostępne.', 503);
            }

            try {
                $rateLimiter = ($this->createRateLimiter)();
                $allowed = $rateLimiter->consume('rate-limit:login:ip:' . $ip, 20, 600);
            }catch (RuntimeException $e) {
                error_log('Redis: nie udało się sprawdzić limitu logowania.');
                throw new ServiceException('Logowanie jest chwilowo niedostępne.', 503, $e);
            }


            if (!$allowed) {
                throw new ServiceException(
                    'Zbyt wiele prób logowania. Spróbuj ponownie za kilka minut', 429
                );
            }


            $credentials = $this->authRepository->getUser($login);

            if (!$credentials) {
                throw new ServiceException("Nieprawidłowy login lub hasło.", 401);
            }

            try {
                $allowedForAccount = $rateLimiter->consume('rate-limit:login:account:' . $credentials->id, 10, 600);
            }catch (RuntimeException $e) {
                error_log('Redis: nie udało się sprawdzić limitu logowania dla konta.');
                throw new ServiceException('Logowanie jest chwilowo niedostępne.', 503, $e);
            }

            if(!$allowedForAccount) {
                throw new ServiceException('Nieprawidłowy login lub hasło.', 401);
            }


            if (!password_verify($password, $credentials->passwordHash)) {
                throw new ServiceException("Nieprawidłowy login lub hasło.", 401);
            }

            return new UserDto(
                id: $credentials->id,
                login: $credentials->login
            );

        } catch (RepositoryException $e) {
            throw new ServiceException("Wystąpił błąd podczas autoryzacji", 500, $e);
        }
    }
}
