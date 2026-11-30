-- Wykonaj po wdrożeniu pliku public/images/pages/family-training.webp.
-- Podmieniamy tylko znane adresy tego samego zdjęcia; oryginały zostają na dysku.
UPDATE homepage_posts
SET payload = JSON_SET(payload, '$.image.src', '/images/pages/family-training.webp')
WHERE type = 'image_text_list'
  AND JSON_UNQUOTE(JSON_EXTRACT(payload, '$.image.src')) IN (
    '/images/family-training.png',
    '/images/pages/family-training.png',
    '/uploads/homepage/karate_a131db309001f70b14bf57e9cfaf6496.png',
    '/public/uploads/homepage/karate_a131db309001f70b14bf57e9cfaf6496.png'
  );
