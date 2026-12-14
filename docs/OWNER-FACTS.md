# Owner facts (single place to answer)

Fill in what you know. AI assistants read this file and must not guess anything that is blank. Update the date when you change an answer. Do not put passwords or secrets here (this repo is public).

## Decided
| Topic | Answer | Date |
|---|---|---|
| Google Analytics IDs | Keep both: G-0C646S1FQ0 and G-6S5PCEVXH4 | 2026-10-13 |
| Menu and page structure | Approved (see `docs/SITE-ARCHITECTURE.md`) | 2026-10-12 |
| Duplicate and orphan pages | Hide unclear ones temporarily; review at the end | 2026-10-12 |
| Swiss tent facilities | All Swiss tents have a king-size bed, attached bathroom with hot/cold shower, tea and coffee maker, toiletries, study table, full-length mirror and towels. | 2026-10-14 |
| Guide languages | English, Hindi, Bengali, Italian, French, Spanish and German; ask before promising any additional language. | 2026-10-14 |
| Car services | SUV and sedan arrangements across Rajasthan and Delhi; drivers can communicate in Hindi and English. Confirm route, vehicle and availability for each booking. | 2026-10-14 |
| Instagram profile | `https://www.instagram.com/garhjaisal/` | 2026-10-14 |
| Garh Jaisal's Kitchen Maps destination | `https://maps.app.goo.gl/28gGJ6tX8xoanQ9D8`; use this destination for the restaurant directions QR. Owner also supplied the Google Maps embed URL. | 2026-10-14 |
| Desert Camp imagery | Owner-provided image assets are in `img/Desert_Camp/`; visually review subject/caption mapping before release. Do not restore removed or unlicensed images. | 2026-10-14 |
| Jaisalmer Fort walk | Planned walk focuses on Jain temples inside Jaisalmer Fort, the Palace Museum and a heritage street walk. Current price and guide-language availability are confirmed on WhatsApp for the requested date. | 2026-10-14 |
| Haveli history | Owner describes the haveli inside Jaisalmer Fort as approximately 750 years old, renovated into a hotel run by the Chouhan family. | 2026-11-24 |
| Jaisalmer Airport sedan transfer | ₹1,100 for a one-way airport pickup or drop-off by sedan. Railway station, other vehicle types and intercity fares are quoted. | 2026-12-11 |
| Jaisalmer intercity one-way fares | Same prices in either direction, per vehicle. Jodhpur: ₹5,000 sedan, ₹6,800 SUV. Jaipur and Udaipur: ₹9,000 sedan, ₹11,000 SUV. | 2026-12-11 |
| Delhi Airport and Rajasthan travel | Offer Delhi Airport pickup and return, car-only Rajasthan travel, and Rajasthan tours with a car and hotels arranged by enquiry. | 2026-11-24 |
| Heritage Room capacity and cancellation | One king-size bed and a maximum of two guests per room. Full refund for cancellations more than 30 days before scheduled check-in. Cancellations 30 days or fewer before check-in are non-refundable. | 2026-11-27 |
| Scheduled desert safari departures | 2:30 PM in summer and 1:30 PM in winter. Confirm seasonal changeover dates and pickup arrangements. | 2026-11-27 |
| Free daily guided walk | Daily at 9 am, English only, approximately 2.5 hours. Register in person at Garh Jaisal Haveli. The previous half-day and full-day guided offers are retired. | 2026-12-11 |
| Tanot Mata Temple | Offer a car trip by enquiry. Confirm travel-date availability, route, access and price with the guest. | 2026-11-24 |

## Needed to unblock pages
| # | Question | Answer | Unblocks |
|---|---|---|---|
| 1 | Longewala tour: route and stops, distance, duration, start time, vehicle and capacity, guide language, fees included?, meals?, pickup | Still unconfirmed; enquiry-only presentation, no fixed itinerary or operating promise. | `longewala-tour.php` |
| 2 | Rajasthan tours: which routes, single or multi-day, price shown or "on request" | Car-only or car with hotels by enquiry approved 2026-11-24. Sample city combinations are suggestions; route and quote require confirmation. | `rajasthan-tours.php` |
| 3 | Is `explore-the-desert` a different full-day product from the sunset safari? If yes, how? | No distinct fixed package confirmed; use a custom desert enquiry rather than duplicate the sunset safari. | `explore-the-desert.php` |
| 4 | Heritage Room website rates | Same rates for all interiors per room, per night, including taxes. 1 Oct 2026–31 Mar 2027: ₹5,500 CPAI or ₹4,700 EPAI. 21 Dec 2026–4 Jan 2027 inclusive: ₹6,500 CPAI or ₹5,700 EPAI. Extra bed on request in Rising Sun, Sweet Purple, Green and Opium only. Per bed, per night: ₹1,800 (CPAI) with a CPAI room booking or ₹1,500 (CPAI) with an EPAI room booking. | Rooms |
| 5 | Cancellation and booking policy | Owner supplied the guest-facing Booking Terms and Conditions on 2026-11-24. | `booking-policy.php` |
| 6 | Guest privacy policy | Owner supplied the guest-facing Privacy Policy on 2026-11-24. | `privacy.php` |
| 7 | Check-in and check-out times, early-arrival access and luggage storage | NEEDS OWNER INPUT: confirm official times and whether early check-in or luggage storage can be arranged. Do not publish a specific time or promise before approval. | Rooms, Directions, schema |
| 8 | Real guest reviews you may quote (text, first name, source, date) | | Home, Rooms |
| 9 | Rooftop kitchen: opening hours, closed days, last seating and same-day cut-off | Rooftop dinner hours are 5:00–10:30 PM, with last seating at 10:00 PM. Closed days and special same-day cut-offs still need confirmation. | Dining and server-only configuration |
| 10 | Reception hours and late-arrival process (the site previously showed 7:00 AM to 10:30 PM: confirm) | NEEDS OWNER INPUT: confirm current reception hours and whether meet-and-assist or luggage help can be arranged outside those hours. Do not state a fixed advance-notice rule unless approved. | Directions |
| 11 | Hosting: cPanel PHP version, can the repo be deployed through cPanel Git? | | Sprint 3 |
| 12 | Photos missing for any page (list pages where you want new images) | Owner-provided Desert Camp photos are available in `img/Desert_Camp/`; continue to request page-specific images where the current library is insufficient. | Design |
| 13 | Which researched Jaisalmer itinerary themes may become actual offerings? Approve each theme and confirm route/stops, duration, vehicle, guide, access/permissions, fees, inclusions and price | | Car & City Tours and future detail pages |
| 14 | Which exact Instagram posts/reels should be embedded on the restaurant page? | NEEDS OWNER INPUT: profile URL is confirmed, but specific public post/reel URLs have not been supplied. Keep a lightweight profile link until direct URLs are approved. | `restaurant.php` |
| 15 | Are the current restaurant menu items and prices still accurate? | The owner supplied the printed menu for website use on 2026-11-24. Use it as the source for dishes and prices. Ask the kitchen to confirm recipe details and vegan options. | `include/menu-data.php`, `restaurant.php` |
| 16 | Intercity and additional transfer fares | Confirm group vehicle and railway or other local fares, fare inclusions, vehicle photographs, seats and luggage capacities. | `car-rental.php` |


## Research-led tour ideas — not approved offers

These are candidates for review, not a promise that Garh Jaisal Haveli currently operates or can arrange them. Keep public copy framed as an enquiry until the owner approves each option and its operational details. See `docs/JAISALMER-TOUR-RESEARCH.md` for official destination sources and suggested validation.

- Havelis and architecture route.
- Jain temples and Fort architecture visit.
- Gadisar Lake / Bada Bagh / Vyas Chhatri photography route (may require separate outings).
- Kuldhara heritage and desert landscape visit.
- Akal Wood Fossil Park or Desert National Park nature route (separate options; wildlife is never guaranteed).
- Longewala War Memorial history excursion (visitor requirements and travel logistics must be verified).

## Implementation notes (2026-10-27)

- The six Car & City itinerary themes are research-led examples, not an exhaustive product catalogue. Guests may ask about other places or combinations, but every custom route remains an unconfirmed enquiry until the hotel checks feasible routing, visitor access/rules, transport/guide availability, timing, fees and price.
- The custom itinerary builder should only prepare a WhatsApp message in the visitor's browser. Do not store submitted travel details, create a booking, or imply that the hotel has confirmed a tour.

## Implementation notes (2026-10-26)

- The existing public Contact and Directions pages display primary and alternate phone numbers plus two email destinations. Preserve those established destinations and keep rendered links backed by `include/site-config.php`; change them only after owner confirmation.
- Shared Hotel, ContactPage and Restaurant JSON-LD telephone/email values must derive from the same public contact configuration as rendered links. Preserve the existing published structured-data phone formatting.

## Implementation notes (2026-10-17)

- A restaurant request is an enquiry, not a confirmed table reservation. Do not label it as confirmed until the hotel checks availability.
- Provide exact opening hours, closed days, last seating and same-day cut-off before configuring online requests. An empty closed-day list is not verified operating hours.
- Private enquiry storage needs a confirmed operator-access method, backup/retention policy and approved privacy wording. Test real email delivery on staging.
- Confirm the current menu items and prices before enabling public price display.

## Backend remediation follow-up (2026-10-17)

- Table requests produce a reference and remain unconfirmed until the hotel replies. Supply real restaurant hours, closed days, last seating, same-day cut-off and online party-size policy before configuring those constraints.
- Confirm the public menu before enabling `include/menu-data.php` price display.
- Approve the privacy/controller wording, the lead log operator, backup/retention requirements, and a staging mail test before production use.


## Guest-facing decision content — 2 November 2026

The shared public wording is maintained in `include/guest-decision-content.php` and rendered through `include/ui/guest-decision-panel.php`.

- **Published on this site** means the information is already represented in the current public route or a maintained data registry. It is not a substitute for checking that the underlying fact remains current.
- **Confirm with the hotel** means the site intentionally does not publish a fixed value or service promise. Do not change this status or add a public value until the owner confirms the exact wording and operating details.
- Room dimensions, maximum occupancy, bed configuration where not stated, room-specific access details, check-in/check-out, cancellation terms, current dining hours/menu/prices, dietary arrangements, transfer quotes, reception hours and luggage assistance must remain in the confirmation group until approved.
- The `stay` Contact topic creates a structured question for room suitability and booking terms. It does not change rates, reserve a room or imply policy approval.
- Superseded by the owner-supplied printed menu on 2026-11-24: publish approved dishes and prices; ask the kitchen to confirm recipe details and vegan options.

When approving a fact, update the answer here first, then update the matching guest decision record and the source page/data registry in the same change. Record the date of approval. Do not infer that a blank answer is a negative or a service that is not offered.
