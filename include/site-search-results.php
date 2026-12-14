<?php

/** Shared, request-independent ranker for header and fallback search. */
function gj_search_query($rawQuery): string {
    return is_string($rawQuery) && preg_match('/^.{0,100}/us', trim($rawQuery), $prefix) === 1
        ? $prefix[0]
        : '';
}

function gj_search_results(string $query, int $limit = 7): array {
    $normalize = static function (string $value): string {
        return trim((string) preg_replace('/[^\p{L}\p{M}\p{N}]+/u', ' ', $value));
    };
    $terms = array_slice(array_unique(explode(' ', strtolower($normalize($query)))), 0, 12);
    $entries = [
        ['room.php', 'Heritage Rooms', 'Seven interiors, room photos and one Heritage Room category.', 'hotel stay accommodation room king size floor occupancy bed book rates ジャイサルメールの客室 ジャイサルメールホテル 宿泊 部屋 ヘリテージルーム'],
        ['restaurant.php#menu', 'Rooftop menu', 'See dishes, prices and dietary notes at Garh Jaisal’s Kitchen.', 'dinner breakfast vegetarian vegan restaurant food'],
        ['restaurant.php#reserve', 'Request a table', 'Check rooftop service hours and ask about a table or candlelight dinner.', 'restaurant reservation kitchen hours dinner last order'],
        ['direction.php', 'Getting Here', 'Steep, uneven cobbles from Fort Parking, with walking directions and driver instructions.', 'arrival parking luggage baggage access accessible accessibility mobility wheelchair directions route walking stairs steps steep uphill slope uneven cobbles cobblestones'],
        ['booking-policy.php#cancellation-policy', 'Booking terms and cancellations', 'Read the payment, refund and cancellation terms for your stay.', 'refund cancellation policy deposit rules checkout'],
        ['car-rental.php', 'Private transfers', 'Airport and station pickups, intercity cars and luggage details.', 'vehicle Jaisalmer Delhi Jodhpur airport railway station pickup pickups transport train car transfer'],
        ['heritage-rickshaw-tours.php', 'Heritage Rickshaw Tours', 'Three Jaisalmer sightseeing routes by auto-rickshaw, including sunset and Bada Bagh.', 'tuk tuk tuktuk auto taxi city tour gadisar lake vyas chhatri patwon ki haveli bada bagh cenotaphs sightseeing'],
        ['pack.php', 'Experiences', 'Desert safaris, guided city tours and Rajasthan journeys.', 'camel tour activities itinerary day trip ジャイサルメール ツアー 市内観光'],
        ['about.php', 'The Haveli', 'The Chouhan family and the restored sandstone haveli.', 'history hosts heritage fort architecture'],
        ['gallery.php', 'Photo gallery', 'See the haveli, rooms, rooftop and desert.', 'pictures interior scenery photos'],
        ['blog.php', 'Journal', 'Local guides for exploring Jaisalmer and the Thar.', 'articles blog local tips travel'],
        ['contact.php', 'Contact the hotel', 'Phone, email, WhatsApp and the enquiry form.', 'help questions talk'],
    ];
    foreach (require __DIR__ . '/rooms-data.php' as $room) {
        $slug = trim(preg_replace('/[^a-z0-9]+/i', '-', strtolower($room['name'])), '-');
        $roomNameAliases = preg_replace('/([a-z])([A-Z])/', '$1 $2', $room['name']);
        $entries[] = ['room.php#room-' . $slug, $room['name'], 'Heritage Room interior · ' . $room['kicker'], $roomNameAliases . ' ' . implode(' ', $room['features'])];
    }
    $experienceSearchAliases = [
        'desert-safari' => 'ジャイサルメール デザートサファリ 砂漠サファリ キャメルサファリ ラクダ',
        'guided-jaisalmer-tour' => 'free daily guided walking tour English 9 am ジャイサルメール ガイド付きツアー 市内観光',
        'rajasthan-tours' => 'ラジャスタンツアー ラジャスタン周遊 ラジャスタン旅行 ラージャスターン ラジャスターン',
    ];
    foreach (require __DIR__ . '/experience-data.php' as $slug => $experience) {
        if (($experience['status'] ?? 'live') === 'live' && is_file(dirname(__DIR__) . '/' . $slug . '.php')) {
            $entries[] = [$slug . '.php', $experience['menu_label'] ?? $experience['h1'], $experience['description'], $experienceSearchAliases[$slug] ?? ''];
        }
    }
    $guideSearchAliases = [
        'how-to-reach-jaisalmer-ja' => 'Japanese 日本語 アクセス 交通 ジャイサルメール空港 鉄道 列車 電車 駅 バス 駐車場',
    ];
    require_once __DIR__ . '/journal-locales.php';
    $archivePaths = gj_journal_archive_paths();
    foreach (gj_journal_locales() as $locale => $copy) {
        if ($locale === 'en') continue;
        $entries[] = [$archivePaths[$locale], $copy['archive_title'], $copy['archive_description'], $copy['name'], $locale];
    }
    foreach (require __DIR__ . '/editorial-guides-data.php' as $slug => $guide) {
        if (($guide['status'] ?? 'live') === 'live' && is_file(dirname(__DIR__) . '/' . $slug . '.php')) {
            $entries[] = [$slug . '.php', $guide['h1'], $guide['description'], trim(($guideSearchAliases[$slug] ?? '') . ' ' . implode(' ', (array) ($guide['search_aliases'] ?? []))), $guide['language'] ?? 'en'];
        }
    }

    $matches = [];
    if ($terms !== ['']) {
        $termPatterns = [];
        foreach ($terms as $term) {
            $escapedTerm = preg_quote($term, '/');
            // Match terms inside unspaced Japanese and Thai compounds or before Korean particles.
            $termPatterns[] = preg_match('/[\p{Han}\p{Hiragana}\p{Katakana}\p{Hangul}\p{Thai}]/u', $term)
                ? '/' . $escapedTerm . '/iu'
                : '/(?<![\p{L}\p{M}\p{N}])' . $escapedTerm . '(?![\p{L}\p{M}\p{N}])/iu';
        }
        foreach ($entries as $entry) {
            [$href, $title, $description, $keywords] = $entry;
            $titleText = $normalize($title);
            $keywordsText = $normalize($keywords);
            $descriptionText = $normalize($description);
            $score = 0;
            foreach ($termPatterns as $pattern) {
                if (preg_match($pattern, $titleText)) {
                    $score += 5;
                } elseif (preg_match($pattern, $keywordsText)) {
                    $score += 3;
                } elseif (preg_match($pattern, $descriptionText)) {
                    $score++;
                } else {
                    continue 2;
                }
            }
            if ($href === 'room.php' && in_array(strtolower($query), ['room', 'rooms', 'hotel room', 'hotel rooms'], true)) {
                $score += 10;
            }
            $matches[$href] = ['title' => $title, 'description' => $description, 'score' => $score, 'language' => $entry[4] ?? 'en'];
        }
        uasort($matches, static function (array $left, array $right): int {
            return $right['score'] <=> $left['score'];
        });
        $matches = array_slice($matches, 0, $limit, true);
    }
    return $matches;
}
