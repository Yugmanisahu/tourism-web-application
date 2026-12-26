-- Seed data for Tourism Web Application
-- Run `php database/setup_demo_users.php` after importing schema.sql and seed.sql
-- to create working demo user & admin accounts with real bcrypt password hashes.
USE tourism_portal;

INSERT IGNORE INTO destinations
  (title, slug, location, state, category, price_per_person, duration_days, best_season, image_url, short_description, description, highlights, is_featured)
VALUES
  (
    'Chitrakote Falls',
    'chitrakote-falls',
    'Jagdalpur, Bastar',
    'Chhattisgarh',
    'Nature',
    4500.00,
    2,
    'July - October',
    'https://images.unsplash.com/photo-1432405972618-c60b0225b8f9?auto=format&fit=crop&w=1200&q=80',
    'India''s broadest horseshoe-shaped waterfall, framed by lush forests and dramatic basalt cliffs.',
    'Often called the Niagara of India, Chitrakote Falls spans nearly 300 meters across the Indravati River during monsoon season. Visitors can enjoy boat rides below the mist, sunrise viewpoints, Bastar tribal craft markets, and nearby Tirathgarh Falls.',
    'Horseshoe Waterfall|Indravati Boat Ride|Tirathgarh Falls|Bastar Handicrafts',
    1
  ),
  (
    'Sirpur Heritage Town',
    'sirpur-heritage-town',
    'Mahasamund',
    'Chhattisgarh',
    'Heritage',
    3800.00,
    2,
    'October - March',
    'https://images.unsplash.com/photo-1582510003544-4d00b7f74220?auto=format&fit=crop&w=1200&q=80',
    'Ancient Buddhist, Hindu, and Jain archaeological treasures nestled beside the Mahanadi River.',
    'Sirpur is a tranquil historical town featuring the famed 7th-century Laxman Temple, excavated Buddhist viharas, serene river ghats, and intricate terracotta art that showcase centuries of architectural excellence.',
    'Laxman Temple|Buddhist Viharas|Mahanadi Riverfront|Heritage Museum',
    1
  ),
  (
    'Barnawapara Wildlife Sanctuary',
    'barnawapara-wildlife-sanctuary',
    'Baloda Bazar',
    'Chhattisgarh',
    'Adventure',
    6200.00,
    2,
    'November - May',
    'https://images.unsplash.com/photo-1516426122078-c23e76319801?auto=format&fit=crop&w=1200&q=80',
    'Dense sal and teak woodlands offering guided jungle safaris, birdwatching, and eco-lodges.',
    'Spread over 245 sq. km, Barnawapara is known for its rolling hills, peaceful eco-tourism camps, and sightings of Indian gaur, spotted deer, leopards, and over 150 species of native and migratory birds.',
    'Guided Jeep Safari|Eco-Camp Stay|Birdwatching|Sal Forest Trails',
    0
  ),
  (
    'Jaipur Royal Circuit',
    'jaipur-royal-circuit',
    'Jaipur',
    'Rajasthan',
    'Heritage',
    9500.00,
    3,
    'October - March',
    'https://images.unsplash.com/photo-1599661046289-e31897846e41?auto=format&fit=crop&w=1200&q=80',
    'Explore majestic hilltop forts, pink sandstone palaces, vibrant bazaars, and Rajasthani cuisine.',
    'Immerse yourself in the Pink City with curated tours of Amber Fort, Hawa Mahal, City Palace, and Jantar Mantar. Evening walks through Johari Bazaar and authentic dal-baati-churma dining complete the experience.',
    'Amber Fort|Hawa Mahal|City Palace|Local Bazaar Walk',
    1
  ),
  (
    'South Goa Coastal Retreat',
    'south-goa-coastal-retreat',
    'Palolem & Colva',
    'Goa',
    'Beach',
    11800.00,
    4,
    'November - February',
    'https://images.unsplash.com/photo-1512343879784-a960bf40e7f2?auto=format&fit=crop&w=1200&q=80',
    'Golden palm-lined beaches, dolphin-spotting cruises, Portuguese heritage quarters, and seafood.',
    'Unwind along calm crescent shores in South Goa. This itinerary balances relaxing beachside mornings, kayaking through backwaters, colonial architecture walks, and sunset catamaran cruises.',
    'Palolem Beach|Sunset Cruise|Backwater Kayak|Portuguese Churches',
    1
  ),
  (
    'Manali & Solang Valley',
    'manali-solang-valley',
    'Kullu Valley',
    'Himachal Pradesh',
    'Hill Station',
    12900.00,
    4,
    'March - June & Dec - Feb',
    'https://images.unsplash.com/photo-1626621341517-bbf3d9990a23?auto=format&fit=crop&w=1200&q=80',
    'Snow-dusted Himalayan peaks, pine-lined valleys, paragliding adventures, and cozy cafes.',
    'Escape into the high altitude charm of Manali with scenic excursions to Solang Valley, Hadimba Temple, Old Manali cafes, and Atal Tunnel viewpoints surrounded by dramatic alpine ridges.',
    'Solang Valley|Atal Tunnel|Hadimba Temple|Alpine Cafes',
    1
  ),
  (
    'Varanasi Ganga Experience',
    'varanasi-ganga-experience',
    'Varanasi',
    'Uttar Pradesh',
    'Spiritual',
    7400.00,
    3,
    'October - March',
    'https://images.unsplash.com/photo-1561361058-c24cecae35ca?auto=format&fit=crop&w=1200&q=80',
    'Witness timeless sunrise boat rides, evening Ganga Aarti, and sacred historic ghats.',
    'One of the world''s oldest living cities invites you to experience serene dawn rows along the Ganges, cultural heritage walks through narrow alleys, Sarnath excursions, and evening Aarti rituals.',
    'Sunrise Boat Ride|Ganga Aarti|Sarnath Tour|Old City Walk',
    0
  ),
  (
    'Munnar Tea Hills',
    'munnar-tea-hills',
    'Idukki',
    'Kerala',
    'Hill Station',
    10600.00,
    3,
    'September - March',
    'https://images.unsplash.com/photo-1593693411515-c20261bcad6e?auto=format&fit=crop&w=1200&q=80',
    'Rolling emerald tea estates, misty Western Ghat viewpoints, and aromatic spice gardens.',
    'Drift through cool mountain air in Munnar with guided plantation walks, Eravikulam National Park views, Mattupetty Dam boating, and fresh estate tea tastings.',
    'Tea Plantations|Eravikulam Park|Mattupetty Dam|Spice Garden',
    1
  );
