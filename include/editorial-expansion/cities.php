<?php

$cityEdition = static function (string $title, string $description, string $lede, string $answer, string $alt, string $caption, string $aliases, array $stops): array {
    return [
        'title' => $title,
        'description' => $description,
        'lede' => $lede,
        'quick_answer' => $answer,
        'hero_alt' => $alt,
        'hero_caption' => $caption,
        'search_aliases' => $aliases,
        'sections' => array_map(static function (array $stop): array {
            return ['id' => $stop[0], 'heading' => $stop[1], 'paragraphs' => array_slice($stop, 2)];
        }, $stops),
    ];
};

return [
    'jaipur-travel-guide' => [
        'topic' => 'itineraries',
        'hero_image' => 'img/journal/jaipur-hawa-mahal.webp',
        'sources' => [
            ['url' => 'https://www.tourism.rajasthan.gov.in/jaipur.html', 'label' => 'Rajasthan Tourism: Jaipur', 'note' => 'Official introduction to the palaces and old-city sights.'],
            ['url' => 'https://whc.unesco.org/en/list/1605/', 'label' => 'UNESCO World Heritage Centre: Jaipur City', 'note' => 'History of the walled city founded in 1727 and its planned street grid.'],
        ],
        'editions' => [
            'en' => $cityEdition(
                'Jaipur Travel Guide: Amber Fort and the Pink City',
                'Plan one or two days in Jaipur with Amber Fort, Hawa Mahal, City Palace and Jantar Mantar. See how to continue to Jaisalmer.',
                'Jaipur separates neatly into two days: one for the lanes of the Pink City and one for Amber, the hilltop palace complex outside the centre. The old city was laid out by Sawai Jai Singh II in 1727, and its orderly streets are still part of the experience.',
                'Use one day for Jaipur’s walled city and another for Amber Fort. With only one day, start at Amber, then choose two stops around City Palace.',
                'Hawa Mahal and its rows of latticed windows in Jaipur',
                'Hawa Mahal faces a busy street in Jaipur’s walled city.',
                'jaipur sightseeing pink city amber amer fort palace hawa mahal things to do jaipur to jaisalmer',
                [
                    ['pink-city', 'Start in the Pink City', 'See Hawa Mahal for its screen-like sandstone façade, then walk toward City Palace. Pick the palace museum for royal textiles or Jantar Mantar next door for the monumental astronomical instruments. Leave time for the adjoining bazaars instead of adding every museum.'],
                    ['amber-fort', 'Give Amber Fort its own morning', 'Amber, also written Amer, is outside central Jaipur. Its uphill approach and succession of courtyards reward an early start and comfortable shoes. Allow extra time if you want to stop for the view across the lake below the palace.'],
                    ['plan-your-time', 'How to use one or two days', 'For a one-day visit, pair Amber with Hawa Mahal and either City Palace or Jantar Mantar. With two days, put the walled city first, then visit Amber at a slower pace. Check separate entry rules, photography policies and the approach on your dates.'],
                    ['onward-route', 'Continue from Jaipur to Jaisalmer', 'Extend the [Golden Triangle](golden-triangle-jaisalmer-guide.php) west via Jodhpur, or compare cities in the [Rajasthan travel guide](rajasthan-travel-guide.php). Ask about [private Jaipur–Jaisalmer transport](car-rental.php) or use [Rajasthan tours](rajasthan-tours.php) to plan a multi-city trip with a Fort stay.'],
                ]
            ),
            'ja' => $cityEdition(
                'ジャイプール観光ガイド：アンベール城とピンクシティ',
                'アンベール城、風の宮殿、シティ・パレス、ジャンタル・マンタルを1〜2日で巡るコース。ジャイサルメールへの移動も紹介します。',
                '旧市街と郊外のアンベール城は、別々の日に回ると余裕が生まれます。旧市街はサワーイー・ジャイ・シング2世が1727年に築いた計画都市で、碁盤目状の通りに商店が並ぶ風景も見どころです。',
                'ピンクシティに1日、アンベール城に1日が目安です。1日しかなければ朝にアンベール城へ行き、午後はシティ・パレス周辺の2か所を選びましょう。',
                'ジャイプールの風の宮殿に並ぶ格子窓',
                'ジャイプール旧市街に面した風の宮殿（ハワー・マハル）。',
                'ジャイプール 観光 ピンクシティ アンベール城 風の宮殿 ジャンタルマンタル ジャイサルメール 移動',
                [
                    ['pink-city', 'ピンクシティの旧市街を歩く', '風の宮殿（ハワー・マハル）では、格子窓が並ぶ砂岩の正面を眺めましょう。王家の衣装や布に興味があればシティ・パレスの博物館へ。天文観測の道具を見たいなら隣のジャンタル・マンタルを選び、バザールを歩く時間も残します。'],
                    ['amber-fort', '朝は丘の上のアンベール城へ', 'アンベール城（アメール城）は中心部の外にあり、坂道といくつもの中庭を歩いて巡ります。歩きやすい靴で早めに向かい、城の下の湖が見える場所にも立ち寄れるよう時間に余裕を。'],
                    ['plan-your-time', '1日と2日の回り方', '1日ならアンベール城、風の宮殿、シティ・パレスかジャンタル・マンタルのいずれか。2日なら旧市街を先に歩き、翌日はアンベール城をゆっくり巡れます。訪問日に合わせて入場条件や写真撮影の規定を確認してください。'],
                    ['onward-route', 'ジャイサルメールへ足を延ばす', '[ゴールデントライアングル](golden-triangle-jaisalmer-guide.php)の後にジョードプル経由で西へ向かう案があります。[ラージャスターン旅行ガイド](rajasthan-travel-guide.php)で街を選び、[ジャイプール発の専用車](car-rental.php)や城塞内の宿泊を組み合わせた[周遊プラン](rajasthan-tours.php)を相談できます。'],
                ]
            ),
            'ko' => $cityEdition(
                '자이푸르 여행 가이드: 암베르성·핑크시티 코스',
                '암베르성, 하와마할, 시티 팰리스, 잔타르 만타르를 하루나 이틀에 둘러보는 코스와 자이살메르 이동 계획을 소개합니다.',
                '핑크시티 구시가지와 도심 밖 암베르성을 서로 다른 날에 둘러보면 여유가 생깁니다. 사와이 자이 싱 2세가 1727년에 세운 성곽 도시에서는 반듯한 거리와 오래된 시장의 흐름이 지금도 이어집니다.',
                '하루는 구시가지, 하루는 암베르성에 쓰는 것을 권합니다. 하루뿐이라면 오전에 암베르성을 보고 오후에는 시티 팰리스 인근에서 두 곳을 고르세요.',
                '격자 창이 늘어선 자이푸르의 하와마할',
                '자이푸르 구시가지의 번화한 거리와 마주한 하와마할.',
                '자이푸르 암베르 요새 아메르성 하와 마할 핑크시티 잔타르 만타르 자이푸르 자이살메르 이동',
                [
                    ['pink-city', '핑크시티 구시가지 둘러보기', '바람의 궁전 하와마할에서 격자 창이 늘어선 사암 외벽을 감상한 뒤 시티 팰리스 쪽으로 걸어보세요. 왕실 복식과 직물에는 시티 팰리스 박물관이, 대형 천문 관측 기구에는 바로 옆 잔타르 만타르가 어울립니다. 주변 시장을 걸을 시간도 남겨두세요.'],
                    ['amber-fort', '암베르성은 아침에 따로 방문', '아메르성이라고도 부르는 암베르성은 자이푸르 중심부 밖 언덕에 있습니다. 경사로와 여러 안뜰을 지나므로 편한 신발을 신고 일찍 출발하세요. 성 아래 호수를 바라볼 시간까지 생각하면 일정이 한결 느긋합니다.'],
                    ['plan-your-time', '하루 또는 이틀 일정 짜기', '하루라면 암베르성, 하와마할, 시티 팰리스 또는 잔타르 만타르로 좁히세요. 이틀이면 첫날 구시가지와 시장을 둘러보고 다음 날 암베르성으로 가면 됩니다. 방문일에 맞춰 각 장소의 입장과 사진 촬영 규정을 확인하세요.'],
                    ['onward-route', '자이살메르로 이어 가기', '[골든트라이앵글](golden-triangle-jaisalmer-guide.php) 뒤에 조드푸르를 거쳐 서쪽으로 갈 수 있습니다. [라자스탄 여행 가이드](rajasthan-travel-guide.php)에서 도시를 비교하고 [자이푸르–자이살메르 전용 차량](car-rental.php) 또는 성 안 숙박을 곁들인 [라자스탄 여행 코스](rajasthan-tours.php)를 문의하세요.'],
                ]
            ),
            'th' => $cityEdition(
                'เที่ยวชัยปุระ: ป้อมอาเมร์และเมืองสีชมพู',
                'วางแผนเที่ยวชัยปุระ 1–2 วัน ชมป้อมอาเมร์ ฮาวามาฮาล ซิตี้พาเลซ และจันตาร์มันตาร์ พร้อมทางต่อไปไจซัลเมอร์',
                'ลองแยกวันเที่ยวเขตเมืองเก่าสีชมพูกับวันชมป้อมอาเมร์นอกตัวเมือง เมืองในกำแพงก่อตั้งโดยสวายชัยสิงห์ที่ 2 ในปี ค.ศ. 1727 ถนนที่วางเป็นตารางและตลาดริมทางยังบอกเล่าที่มาของเมืองได้ดี',
                'เผื่อหนึ่งวันสำหรับเมืองเก่าและอีกวันสำหรับป้อมอาเมร์ ถ้ามีวันเดียวให้ไปป้อมตอนเช้า แล้วเลือกสองจุดใกล้ซิตี้พาเลซในช่วงบ่าย',
                'ด้านหน้าฮาวามาฮาลในชัยปุระที่มีหน้าต่างลายฉลุเรียงกัน',
                'ฮาวามาฮาลตั้งอยู่ริมถนนสายคึกคักในเมืองเก่าชัยปุระ',
                'เที่ยวชัยปุระ ไจปูร์ Jaipur ป้อมอาเมร์ แอมเบอร์ฟอร์ต ฮาวามาฮาล เมืองสีชมพู ชัยปุระไปไจซัลเมอร์',
                [
                    ['pink-city', 'เริ่มที่เมืองสีชมพู', 'ชมด้านหน้าหินทรายและช่องหน้าต่างลายฉลุของฮาวามาฮาล แล้วเดินไปทางซิตี้พาเลซ หากสนใจเครื่องแต่งกายและผ้าของราชสำนักให้เลือกพิพิธภัณฑ์ในพระราชวัง หากสนใจเครื่องมือดาราศาสตร์ให้ไปจันตาร์มันตาร์ที่อยู่ข้างกัน เผื่อเวลาเดินตลาดรอบ ๆ ด้วย'],
                    ['amber-fort', 'ให้ป้อมอาเมร์หนึ่งช่วงเช้า', 'ป้อมอาเมร์หรือแอมเบอร์อยู่นอกย่านใจกลางเมือง เส้นทางมีช่วงขึ้นเนินและต้องเดินผ่านหลายลาน เลือกรองเท้าที่เดินสบายและเผื่อเวลาแวะมองทะเลสาบใต้ป้อม'],
                    ['plan-your-time', 'เที่ยวหนึ่งวันหรือสองวัน', 'ถ้ามีวันเดียวให้จับคู่ป้อมอาเมร์กับฮาวามาฮาล แล้วเลือกซิตี้พาเลซหรือจันตาร์มันตาร์อีกหนึ่งแห่ง ถ้ามีสองวันให้เดินเมืองเก่าวันแรกแล้วค่อยไปอาเมร์วันถัดไป ตรวจสอบเงื่อนไขการเข้าชมและการถ่ายภาพของแต่ละแห่งก่อนเดินทาง'],
                    ['onward-route', 'ต่อจากชัยปุระไปไจซัลเมอร์', 'จาก[เส้นทางสามเหลี่ยมทองคำ](golden-triangle-jaisalmer-guide.php) สามารถเดินทางไปทางตะวันตกผ่านจ๊อดปูร์ได้ เลือกเมืองจาก[คู่มือเที่ยวราชสถาน](rajasthan-travel-guide.php) แล้วสอบถาม[รถส่วนตัวจากชัยปุระ](car-rental.php) หรือ[ทริปหลายเมือง](rajasthan-tours.php) ที่แวะพักในป้อมไจซัลเมอร์'],
                ]
            ),
        ],
    ],
    'jodhpur-travel-guide' => [
        'topic' => 'itineraries',
        'hero_image' => 'img/journal/jodhpur-mehrangarh.webp',
        'sources' => [
            ['url' => 'https://www.tourism.rajasthan.gov.in/jodhpur.html', 'label' => 'Rajasthan Tourism: Jodhpur', 'note' => 'Official information on the Blue City, Jaswant Thada and Ghanta Ghar.'],
            ['url' => 'https://www.mehrangarh.org/visit/mehrangarh-museum/', 'label' => 'Mehrangarh Museum Trust', 'note' => 'Fort museum collections and current visitor information.'],
        ],
        'editions' => [
            'en' => $cityEdition(
                'Jodhpur Travel Guide: Mehrangarh Fort and the Blue City',
                'Plan a day in Jodhpur around Mehrangarh Fort, Jaswant Thada, the clock tower and old-city lanes. See how to continue to Jaisalmer.',
                'Jodhpur makes a useful stop between eastern Rajasthan and Jaisalmer. Its hilltop fort tells the story of Marwar, while the old city below is best seen at a slower pace on foot.',
                'Spend the morning at Mehrangarh Fort and Jaswant Thada. Keep the afternoon for the clock tower, market and a short walk through the Blue City lanes.',
                'Mehrangarh Fort rising above Jodhpur',
                'Mehrangarh Fort sits on a rocky ridge above Jodhpur.',
                'jodhpur sightseeing blue city mehrangarh fort jaswant thada ghanta ghar sardar market jodhpur to jaisalmer',
                [
                    ['mehrangarh', 'Begin at Mehrangarh Fort', 'Leave the first part of the day for the fort’s courtyards, museum rooms and views. The collections of textiles, paintings and objects from royal life add context to the history of Marwar. Ask the museum about step-free access and lift arrangements if the gradients or stairs are a concern.'],
                    ['jaswant-thada', 'Visit Jaswant Thada on the same outing', 'This white marble memorial near Mehrangarh commemorates Jaswant Singh II. It is a quieter companion to the fort visit, with a different view of the rocky setting. If you have another day, consider the trails at Rao Jodha Desert Rock Park and check the heat and trail conditions first.'],
                    ['blue-city', 'Walk from the clock tower into the old city', 'Start at Ghanta Ghar, the clock tower next to the market, and allow time to wander the nearby lanes. Blue-painted houses are scattered through the old city. Keep to public lanes and ask before photographing people or looking into homes.'],
                    ['onward-route', 'Continue from Jodhpur to Jaisalmer', 'Treat the transfer as its own travel block so you can reach Jaisalmer before exploring the Fort lanes. Check [private Jodhpur–Jaisalmer transport](car-rental.php), compare options in the [Rajasthan travel guide](rajasthan-travel-guide.php), or build a multi-city trip through [Rajasthan tours](rajasthan-tours.php).'],
                ]
            ),
            'ja' => $cityEdition(
                'ジョードプル観光ガイド：メヘラーンガル城と青い街',
                'メヘラーンガル城、ジャスワント・タダ、時計塔と旧市街を1日で巡るコースと、ジャイサルメールへの移動を紹介します。',
                'ラージャスターン東部からジャイサルメールへ向かうなら、途中でジョードプルに立ち寄れます。丘の城でマールワール地方の歴史に触れ、麓の旧市街は歩いてゆっくり回りましょう。',
                '午前はメヘラーンガル城とジャスワント・タダ、午後は時計塔と市場、青い家々が点在する旧市街を歩くのがおすすめです。',
                'ジョードプルの街を見下ろすメヘラーンガル城',
                'メヘラーンガル城はジョードプルの岩山の上に建っています。',
                'ジョードプル 観光 ブルーシティ 青い街 メヘラーンガル城 ジャスワントタダ 時計塔 ジャイサルメール 車',
                [
                    ['mehrangarh', 'メヘラーンガル城から始める', '午前中は中庭、博物館の展示室、街の見晴らしに時間を取りましょう。王家の工芸品や絵画、布を通じてマールワールの歴史が見えてきます。坂道や階段が気になる場合は、段差のない動線やエレベーターを博物館に確認してください。'],
                    ['jaswant-thada', '城の近くのジャスワント・タダへ', '白大理石の建物はジャスワント・シング2世の記念廟です。城とは違う角度から岩山を眺められます。時間があればラオ・ジョーダ・デザート・ロック・パークの散策も一案。暑さや遊歩道の状況を確認してから向かいましょう。'],
                    ['blue-city', '時計塔から青い街へ', '市場に隣接するガンタ・ガル（時計塔）を起点にして、周囲の路地へ。青い家は旧市街のあちこちにあります。住居の敷地には入らず、住民の写真を撮るときは一声かけてください。'],
                    ['onward-route', 'ジョードプルからジャイサルメールへ', '都市間の移動と城塞内の観光は時間を分けて考えましょう。[ジョードプル発の専用車](car-rental.php)を確認し、[ラージャスターン旅行ガイド](rajasthan-travel-guide.php)で街の順番を比較できます。[周遊ツアー](rajasthan-tours.php)では複数の街と城塞内の宿泊を相談できます。'],
                ]
            ),
            'ko' => $cityEdition(
                '조드푸르 여행 가이드: 메헤랑가르 요새와 블루시티',
                '메헤랑가르 요새, 자스완트 타다, 시계탑과 구시가지를 하루에 둘러보고 자이살메르로 이어 가는 방법을 알아보세요.',
                '조드푸르는 라자스탄 동부에서 자이살메르로 향하는 길에 들르기 좋습니다. 언덕 위 요새의 전시로 마르와르의 역사를 살피고, 아래의 블루시티 골목은 천천히 걸어보세요.',
                '오전에는 메헤랑가르 요새와 자스완트 타다를 보고, 오후에는 시계탑과 시장 주변의 옛 골목을 걸어보세요.',
                '조드푸르 위 언덕에 솟은 메헤랑가르 요새',
                '메헤랑가르 요새는 조드푸르의 바위 능선 위에 자리합니다.',
                '조드푸르 여행 조드푸르 블루시티 메헤랑가르 메헤란가르 자스완트 타다 시계탑 조드푸르 자이살메르',
                [
                    ['mehrangarh', '메헤랑가르 요새부터 시작', '오전은 요새의 안뜰과 박물관, 조망을 위해 비워 두세요. 직물, 회화, 왕실 생활을 보여주는 소장품을 보면 마르와르의 역사에 맥락이 생깁니다. 경사로나 계단이 걱정된다면 박물관에 승강기와 접근 가능한 동선을 문의하세요.'],
                    ['jaswant-thada', '근처 자스완트 타다 함께 보기', '요새 인근의 하얀 대리석 기념비는 자스완트 싱 2세를 기립니다. 바위 언덕을 다른 각도에서 볼 수 있습니다. 하루 더 머문다면 라오 조다 사막 암석 공원 산책도 고려하되, 더위와 탐방로 상태를 먼저 확인하세요.'],
                    ['blue-city', '시계탑에서 블루시티 골목으로', '시장 옆 간타 가르 시계탑에서 시작해서 주변 골목을 천천히 걸으세요. 파란 집은 구시가지 곳곳에 흩어져 있습니다. 공용 골목으로 다니며 주민을 찍거나 집 안을 들여다보기 전에 허락을 구하세요.'],
                    ['onward-route', '조드푸르에서 자이살메르로', '도시 간 이동 시간과 자이살메르 성 안을 둘러보는 시간은 따로 잡아두세요. [조드푸르–자이살메르 전용 차량](car-rental.php) 옵션을 살펴보고 [라자스탄 여행 가이드](rajasthan-travel-guide.php)에서 도시를 비교하거나 [라자스탄 투어](rajasthan-tours.php)로 여러 도시를 잇는 일정을 구상할 수 있습니다.'],
                ]
            ),
            'th' => $cityEdition(
                'เที่ยวจ๊อดปูร์: ป้อมเมห์รานการ์ห์และเมืองสีฟ้า',
                'เที่ยวจ๊อดปูร์ในหนึ่งวัน ชมป้อมเมห์รานการ์ห์ จัสวันต์ธาดา หอนาฬิกาและเมืองเก่า พร้อมวางแผนต่อไปไจซัลเมอร์',
                'จ๊อดปูร์เป็นจุดแวะที่ช่วยแบ่งการเดินทางจากราชสถานฝั่งตะวันออกไปไจซัลเมอร์ เรียนรู้เรื่องแคว้นมาร์วาร์ในป้อมบนเนิน แล้วลงมาเดินตรอกของเมืองเก่าแบบไม่เร่งรีบ',
                'ใช้ช่วงเช้ากับป้อมเมห์รานการ์ห์และจัสวันต์ธาดา ช่วงบ่ายเดินจากหอนาฬิกาผ่านตลาดและตรอกที่มีบ้านสีฟ้า',
                'ป้อมเมห์รานการ์ห์บนเนินเหนือเมืองจ๊อดปูร์',
                'ป้อมเมห์รานการ์ห์ตั้งอยู่บนสันเขาหินเหนือจ๊อดปูร์',
                'เที่ยวจ๊อดปูร์ โชธปุระ Jodhpur เมืองสีฟ้า เมห์รานการ์ห์ จัสวันต์ธาดา หอนาฬิกา จ๊อดปูร์ไปไจซัลเมอร์',
                [
                    ['mehrangarh', 'เริ่มที่ป้อมเมห์รานการ์ห์', 'เผื่อช่วงเช้าให้ลานภายใน ห้องพิพิธภัณฑ์ และจุดชมเมือง ผ้า ภาพเขียน และของใช้ราชสำนักช่วยให้เข้าใจประวัติแคว้นมาร์วาร์ขึ้น หากมีข้อจำกัดในการเดินขึ้นทางลาดหรือบันได ให้สอบถามพิพิธภัณฑ์เรื่องลิฟต์และเส้นทางที่เข้าถึงได้'],
                    ['jaswant-thada', 'แวะจัสวันต์ธาดาใกล้ป้อม', 'อนุสรณ์หินอ่อนสีขาวแห่งนี้สร้างเพื่อรำลึกถึงจัสวันต์สิงห์ที่ 2 จากที่นี่มองภูมิประเทศรอบป้อมได้อีกมุม หากมีเวลาเพิ่มค่อยพิจารณาเดินที่อุทยานหินทะเลทรายราโอ โชธา โดยตรวจสภาพทางเดินและอากาศร้อนก่อน'],
                    ['blue-city', 'เดินจากหอนาฬิกาเข้าสู่เมืองสีฟ้า', 'ใช้ฆันตาฆาร์หรือหอนาฬิกาข้างตลาดเป็นจุดเริ่มต้น แล้วค่อยเดินสำรวจตรอกใกล้เคียง บ้านทาสีฟ้ากระจายอยู่ในเมืองเก่า อยู่ในทางสาธารณะและขออนุญาตก่อนถ่ายภาพคนหรือมองเข้าไปในบ้าน'],
                    ['onward-route', 'เดินทางจากจ๊อดปูร์ไปไจซัลเมอร์', 'กันเวลาเดินทางระหว่างเมืองไว้ต่างหากจากเวลาเที่ยวป้อมไจซัลเมอร์ ดู[รถส่วนตัวจากจ๊อดปูร์](car-rental.php) เปรียบเทียบเมืองใน[คู่มือเที่ยวราชสถาน](rajasthan-travel-guide.php) หรือวางแผนเที่ยวหลายเมืองผ่าน[ทริปราชสถาน](rajasthan-tours.php)'],
                ]
            ),
        ],
    ],
    'udaipur-travel-guide' => [
        'topic' => 'itineraries',
        'hero_image' => 'img/journal/udaipur-city-palace.webp',
        'sources' => [
            ['url' => 'https://www.citypalacemuseum.org/planyourvisit', 'label' => 'The City Palace Museum, Udaipur', 'note' => 'Official visitor information and a guide to the palace interiors.'],
            ['url' => 'https://www.tourism.rajasthan.gov.in/content/rajasthan-tourism/en/tourist-destinations/lake-pichola.html', 'label' => 'Rajasthan Tourism: Lake Pichola', 'note' => 'The lake, island landmarks and the City Palace on the eastern bank.'],
            ['url' => 'https://www.tourism.rajasthan.gov.in/suggested-itineraries.html', 'label' => 'Rajasthan Tourism: Suggested itineraries', 'note' => 'Official circuit ideas including Jagdish Temple, Saheliyon Ki Bari and the lake.'],
        ],
        'editions' => [
            'en' => $cityEdition(
                'Udaipur Travel Guide: City Palace, Pichola and the Old Town',
                'Plan one or two days in Udaipur with City Palace Museum, Jagdish Temple and Lake Pichola. Compare ways to continue to Jaisalmer.',
                'Udaipur brings the story of Mewar to the shores of Lake Pichola. The City Palace on the eastern bank grew from the royal residence begun in the sixteenth century. From there it is easy to plan an unhurried day in the old town.',
                'Visit the City Palace Museum and nearby Jagdish Temple, then leave the late afternoon for Lake Pichola. With a second day, choose a garden or a second lake.',
                'Udaipur City Palace seen from across Lake Pichola',
                'The City Palace stands on the eastern bank of Lake Pichola in Udaipur.',
                'udaipur sightseeing city palace museum lake pichola jagdish temple lake city udaipur to jaisalmer',
                [
                    ['city-palace', 'Explore the City Palace Museum', 'Allow the morning for the museum’s courtyards, historic rooms and views across the water. Mor Chowk is known for its peacock motifs. Some passages and stairs are narrow, so consult the museum’s visitor information for the route and accessibility before setting out.'],
                    ['old-town', 'Walk the old town and Jagdish Temple', 'After the palace, walk toward Jagdish Temple and leave time for the neighbouring lanes. It is an active place of worship. Dress respectfully, remove shoes where requested, and follow the signs on photography and access.'],
                    ['lake-pichola', 'Leave time for Lake Pichola', 'Enjoy the lake from a public ghat or check whether boat trips are running on your date. From the water you can see the palace skyline and the islands of Jag Niwas and Jag Mandir. If you have a second day, consider the garden at Saheliyon Ki Bari or a walk by Fateh Sagar Lake.'],
                    ['onward-route', 'Combine Udaipur and Jaisalmer', 'Keep the long drive separate from a palace visit. Compare a direct [Udaipur–Jaisalmer car](car-rental.php) with an overnight stop in Jodhpur. Use the [Rajasthan travel guide](rajasthan-travel-guide.php) to pick a route or ask about a private itinerary that ends with a [Fort stay in Jaisalmer](rajasthan-tours.php).'],
                ]
            ),
            'ja' => $cityEdition(
                'ウダイプル観光ガイド：シティ・パレスとピチョーラー湖',
                'ウダイプルのシティ・パレス博物館、ジャグディーシュ寺院、ピチョーラー湖を1〜2日で巡る案。ジャイサルメールへの移動も紹介します。',
                'メーワール王国の歴史が残るウダイプル。ピチョーラー湖の東岸にあるシティ・パレスは16世紀に建設が始まり、その後の世代が建物を増やしました。宮殿から旧市街と湖に向かうと、無理のない1日になります。',
                'シティ・パレス博物館とジャグディーシュ寺院を見て、夕方はピチョーラー湖へ。2日目があれば庭園か別の湖を選びましょう。',
                'ピチョーラー湖の対岸から見たウダイプルのシティ・パレス',
                'シティ・パレスはウダイプルのピチョーラー湖の東岸に建っています。',
                'ウダイプル 観光 ウダイプール シティパレス ピチョーラー湖 ジャグディッシュ寺院 ジャイサルメール 移動',
                [
                    ['city-palace', 'シティ・パレス博物館を見学', '午前は中庭や歴代の部屋を巡り、湖の眺めも楽しみましょう。モール・チョークは孔雀の装飾で知られます。細い通路や階段があるため、動線やアクセスに不安があれば博物館の案内を確認してください。'],
                    ['old-town', '旧市街とジャグディーシュ寺院', '宮殿からジャグディーシュ寺院へ歩き、周辺の路地を回る時間も残します。今も礼拝が行われる寺院なので、肌の露出を抑え、靴を脱ぐ場所や撮影の規定は現地の案内に従いましょう。'],
                    ['lake-pichola', 'ピチョーラー湖で夕方を過ごす', '湖畔の公共のガートから眺めるか、当日のボートの運行を確認しましょう。湖からは宮殿やジャグ・ニワース、ジャグ・マンディルの島が見えます。もう1日あればサヘリヨン・キ・バーリ庭園か、ファテー・サーガル湖の散策へ。'],
                    ['onward-route', 'ウダイプルからジャイサルメールへ', '宮殿の見学日と長距離移動日は分けると余裕が生まれます。[ウダイプルからの専用車](car-rental.php)とジョードプルで1泊する案を比べ、[ラージャスターン旅行ガイド](rajasthan-travel-guide.php)を参考に、城塞内の宿泊を含む[周遊ツアー](rajasthan-tours.php)をご相談ください。'],
                ]
            ),
            'ko' => $cityEdition(
                '우다이푸르 여행 가이드: 시티 팰리스와 피촐라 호수',
                '우다이푸르 시티 팰리스 박물관, 자그디시 사원, 피촐라 호수를 하루나 이틀에 둘러보고 자이살메르로 이어 가는 방법.',
                '피촐라 호숫가에 메와르 왕국의 역사가 남아 있습니다. 동쪽 호숫가의 시티 팰리스는 16세기에 짓기 시작했으며 후대에 걸쳐 확장됐습니다. 궁전을 출발점으로 삼아 구시가지와 호숫가를 천천히 둘러보세요.',
                '시티 팰리스 박물관과 가까운 자그디시 사원을 보고, 늦은 오후에는 피촐라 호수로 가세요. 이틀이면 정원이나 다른 호수를 한 곳 더 고를 수 있습니다.',
                '피촐라 호수 건너편에서 본 우다이푸르 시티 팰리스',
                '시티 팰리스는 우다이푸르 피촐라 호수의 동쪽 물가에 있습니다.',
                '우다이푸르 여행 우다이푸르 시티 팰리스 피촐라호수 피촐라 호수 자그디시 사원 라자스탄 이동',
                [
                    ['city-palace', '시티 팰리스 박물관 둘러보기', '오전에는 박물관 안뜰과 옛 왕실 공간을 둘러보고 호수 전망을 즐겨보세요. 모르 초크에는 공작 장식이 있습니다. 폭이 좁은 통로와 계단이 있으니 이동에 제약이 있다면 박물관 방문 안내를 먼저 확인하세요.'],
                    ['old-town', '구시가지와 자그디시 사원 걷기', '궁전 관람을 마치면 자그디시 사원 쪽으로 걸어가고 주변 골목도 둘러보세요. 지금도 예배가 이루어지는 곳입니다. 단정한 옷차림을 하고 신발을 벗는 곳과 촬영이 제한된 곳은 현장 안내를 따르세요.'],
                    ['lake-pichola', '피촐라 호수에서 늦은 오후 보내기', '호숫가의 공용 계단식 물가에서 풍경을 보거나 당일 배 운항 여부를 확인하세요. 물 위에서는 궁전과 자그 니와스섬, 자그 만디르섬을 볼 수 있습니다. 하루가 더 있다면 사헬리욘 키 바리 정원이나 파테 사가르 호숫가를 골라보세요.'],
                    ['onward-route', '우다이푸르와 자이살메르 이어 가기', '궁전 일정과 장거리 이동을 같은 날에 빡빡하게 넣지 마세요. [우다이푸르–자이살메르 차량](car-rental.php)으로 바로 이동하거나 조드푸르에서 하룻밤 쉬는 방법을 비교하세요. [라자스탄 여행 가이드](rajasthan-travel-guide.php)에서 경로를 고르고 [자이살메르 성 안 숙박을 포함한 일정](rajasthan-tours.php)을 요청할 수 있습니다.'],
                ]
            ),
            'th' => $cityEdition(
                'เที่ยวอุทัยปุระ: ซิตี้พาเลซ ทะเลสาบพิโชลา และเมืองเก่า',
                'เที่ยวอุทัยปุระ 1–2 วัน ชมซิตี้พาเลซ วัดจักดิช และทะเลสาบพิโชลา แล้วเลือกเส้นทางต่อไปไจซัลเมอร์',
                'เรื่องราวของราชวงศ์เมวาร์อยู่ริมทะเลสาบพิโชลา ซิตี้พาเลซฝั่งตะวันออกเริ่มสร้างในคริสต์ศตวรรษที่ 16 และต่อเติมโดยผู้ปกครองรุ่นถัดมา ใช้พระราชวังเป็นจุดเริ่มต้นแล้วเดินเที่ยวเมืองเก่าและริมทะเลสาบในวันเดียวได้',
                'ชมพิพิธภัณฑ์ซิตี้พาเลซและวัดจักดิช แล้วไปทะเลสาบพิโชลาช่วงบ่ายแก่ ๆ ถ้ามีสองวันค่อยเพิ่มสวนหรือทะเลสาบอีกแห่ง',
                'ซิตี้พาเลซแห่งอุทัยปุระมองจากอีกฝั่งของทะเลสาบพิโชลา',
                'ซิตี้พาเลซตั้งอยู่บนฝั่งตะวันออกของทะเลสาบพิโชลาในอุทัยปุระ',
                'เที่ยวอุทัยปุระ อุดัยปูร์ Udaipur ซิตี้พาเลซ ทะเลสาบพิโชลา วัดจักดิช อุทัยปุระไปไจซัลเมอร์',
                [
                    ['city-palace', 'ชมพิพิธภัณฑ์ซิตี้พาเลซ', 'เผื่อช่วงเช้าให้ลาน ห้องพระราชวัง และวิวข้ามทะเลสาบ ลานโมร์โชกขึ้นชื่อเรื่องลายนกยูง ทางเดินและบันไดบางช่วงค่อนข้างแคบ หากต้องการเส้นทางที่เข้าถึงสะดวกให้ดูข้อมูลสำหรับผู้เข้าชมของพิพิธภัณฑ์ล่วงหน้า'],
                    ['old-town', 'เดินเมืองเก่าและแวะวัดจักดิช', 'จากพระราชวังเดินไปวัดจักดิช แล้วเผื่อเวลาเดินตรอกใกล้เคียง วัดยังเป็นสถานที่ประกอบพิธีและสักการะ ควรแต่งกายสุภาพ ถอดรองเท้าตามป้าย และปฏิบัติตามกติกาการถ่ายภาพและการเข้าชม'],
                    ['lake-pichola', 'พักช่วงบ่ายที่ทะเลสาบพิโชลา', 'ชมวิวจากท่าน้ำสาธารณะหรือสอบถามว่าเรือออกในวันเดินทางหรือไม่ จากน้ำจะเห็นแนวพระราชวังและเกาะจักนิวาสกับจักมันดีร์ ถ้ามีอีกวัน ลองเลือกสวนสาเฮลียงกีบารีหรือเดินริมทะเลสาบฟาเตห์สาคร'],
                    ['onward-route', 'จากอุทัยปุระไปไจซัลเมอร์', 'แยกวันขับรถทางไกลออกจากวันชมพระราชวัง เปรียบเทียบ[รถส่วนตัวอุทัยปุระ–ไจซัลเมอร์](car-rental.php) กับแผนแวะค้างคืนที่จ๊อดปูร์ ดู[คู่มือเที่ยวราชสถาน](rajasthan-travel-guide.php) เพื่อเลือกเส้นทาง หรือสอบถาม[ทริปหลายเมืองพร้อมพักในป้อม](rajasthan-tours.php)'],
                ]
            ),
        ],
    ],
];
