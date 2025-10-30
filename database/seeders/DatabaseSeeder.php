<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        // --- Reset related tables safely before seeding ---
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');

        DB::table('event_images')->truncate();
        DB::table('event_skills')->truncate();
        DB::table('events')->truncate();
        DB::table('volunteer_skills')->truncate();
        DB::table('skills')->truncate();
        DB::table('organization_verifications')->truncate();
        DB::table('volunteers')->truncate();
        DB::table('organizations')->truncate();
        DB::table('users')->truncate();

        DB::statement('SET FOREIGN_KEY_CHECKS=1;');


        DB::table('users')->insert([
            ['email' => 'org@example.com', 'password_hash' => bcrypt('password'), 'user_type' => 'organization', 'created_at' => $now, 'last_login' => $now, 'is_active' => true],
            ['email' => 'volunteer@example.com', 'password_hash' => bcrypt('password'), 'user_type' => 'volunteer', 'created_at' => $now, 'last_login' => $now, 'is_active' => true],
        ]);

        $organizationId = DB::table('organizations')->insertGetId([
            'user_id' => 1,
            'org_name' => 'Helping Hands Org',
            'org_type' => 'Non-Profit',
            'registration_number' => 'HH-2025-001',
            'contact_person' => 'Jane Doe',
            'phone' => '+639171234567',
            'address' => '123 Charity Street, Manila',
            'description' => 'We organize volunteer activities for communities.',
            'logo_image' => 'logos/hh.png',
            'is_verified' => true,
            'verified_at' => $now,
        ]);

        $skillIds = [];
        $skillIds[] = DB::table('skills')->insertGetId([
            'skill_name' => 'First Aid',
            'description' => 'Knowledge of basic first aid techniques.',
            'category' => 'Medical',
        ]);
        $skillIds[] = DB::table('skills')->insertGetId([
            'skill_name' => 'Cooking',
            'description' => 'Ability to prepare meals for events.',
            'category' => 'Hospitality',
        ]);

        DB::table('event_images')->delete();
        DB::table('events')->delete();

        $events = [
            [
                'organization_id' => $organizationId,
                'event_name' => 'Green Steps: Urban Restoration and Eco-Awareness Drive',
                'description' => "EcoHope PH's weekend reforestation and eco-awareness campaign to restore green spaces and promote sustainability.",
                'long_description' => "
        > **Description:**  
        Join us in taking Green Steps toward a more sustainable Metro Manila! EcoHope PH, a youth-led environmental organization, is launching a weekend reforestation and eco-awareness campaign in Quezon City. This initiative aims to restore green spaces and educate communities about sustainable living — one tree and one conversation at a time.  
        We’re calling on passionate volunteers to help us plant, teach, and inspire. Whether you're into hands-on work or community engagement, there’s a role for you in this movement.

        > **What is the event about?**  
        Green Steps is a weekend volunteering initiative by EcoHope PH focused on urban reforestation and environmental education. Volunteers will help plant native trees and conduct eco-awareness activities with local residents and youth. The goal is to promote sustainability, restore biodiversity, and empower communities to take action for the environment — starting right here in Metro Manila.

        > **When and Where?**  
        - **Event Date:** Saturday, November 16, 2025  
        - **Time:** 8:00 AM – 12:00 NN  
        - **Location:** Barangay Escopa III, Project 4, Quezon City  
        - **Meet-up Point:** Barangay Escopa III Covered Court  
        - **Google Maps:** View location (replace with actual link)

        > **Responsibilities:**  
        🌳 Tree Planting Team – Dig, plant, and water native seedlings  
        📚 Eco-Education Team – Facilitate talks and games about sustainability  
        📦 Logistics Team – Setup, registration, and cleanup  

        > **What to Bring:**  
        Wear comfortable clothes and closed shoes, bring a refillable bottle and eco-snacks.  
        Arrive by **7:45 AM** for registration.  

        > **SDGs:**  
        SDG 13 – Climate Action  
        SDG 15 – Life on Land  
        SDG 11 – Sustainable Cities and Communities
                ",
                'category' => 'Environment',
                'event_date' => '2025-11-16',
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'location' => 'Barangay Escopa III, Project 4, Quezon City',
                'max_volunteers' => 50,
                'registered_count' => 0,
                'status' => 'upcoming',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'organization_id' => $organizationId,
                'event_name' => 'Read & Rise: Weekend Literacy Program',
                'description' => "BrightFutures Org’s weekend literacy initiative uplifting underprivileged children through reading and mentorship.",
                'long_description' => "
        > **Description:**  
        Be a changemaker in your own city! BrightFutures Org invites you to join the Read & Rise weekend reading sessions in Metro Manila. This initiative provides free educational materials and guided reading support to help children build confidence, comprehension, and a lifelong love of learning.  

        > **What is the event about?**  
        Read & Rise is a weekend literacy program uplifting underprivileged children through guided reading sessions and educational resources. Volunteers help in storytelling, comprehension, and mentorship.  

        > **When and Where?**  
        - **Volunteer Sessions:** Every Saturday, 9:00 AM – 11:30 AM  
        - **Location:** Barangay Addition Hills Community Center, Mandaluyong City  
        - **Meet-up Point:** Front gate by 8:45 AM  

        > **Responsibilities:**  
        📖 Facilitate reading sessions  
        🧒 Assist and encourage children  
        🧹 Support setup and cleanup  

        > **What to Bring:**  
        Arrive early, wear comfortable clothes, and bring a refillable water bottle.  

        > **SDGs:**  
        SDG 4 – Quality Education  
        SDG 10 – Reduced Inequalities  
        SDG 1 – No Poverty
                ",
                'category' => 'Education',
                'event_date' => '2025-11-22',
                'start_time' => '09:00:00',
                'end_time' => '11:30:00',
                'location' => 'Barangay Addition Hills Community Center, Mandaluyong City',
                'max_volunteers' => 30,
                'registered_count' => 0,
                'status' => 'upcoming',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'organization_id' => $organizationId,
                'event_name' => 'Kusina at Kabuhayan: Community Outreach Program',
                'description' => "Bayanihan Hands’ feeding and livelihood training program for low-income families in Pasay City.",
                'long_description' => "
        > **Description:**  
        Join Bayanihan Hands in Kusina at Kabuhayan, a weekend outreach combining feeding activities and livelihood workshops for families in Pasay City.  

        > **What is the event about?**  
        Provides nutritious meals and hands-on livelihood training. Volunteers assist in food distribution, workshop facilitation, and logistics.  

        > **When and Where?**  
        - **Event Date:** Sunday, November 17, 2025  
        - **Time:** 8:00 AM – 12:00 NN  
        - **Location:** Barangay 201 Covered Court, Pasay City  
        - **Meet-up Point:** Barangay 201 gate by 7:45 AM  

        > **Responsibilities:**  
        🍽️ Feeding Team – Distribute meals  
        🧵 Workshop Support – Assist facilitators  
        📋 Logistics – Registration & setup  

        > **What to Bring:**  
        Wear comfortable clothes, bring water and snacks.  

        > **SDGs:**  
        SDG 2 – Zero Hunger  
        SDG 8 – Decent Work and Economic Growth  
        SDG 10 – Reduced Inequalities
                ",
                'category' => 'Community',
                'event_date' => '2025-11-17',
                'start_time' => '08:00:00',
                'end_time' => '12:00:00',
                'location' => 'Barangay 201 Covered Court, Pasay City',
                'max_volunteers' => 60,
                'registered_count' => 0,
                'status' => 'upcoming',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'organization_id' => $organizationId,
                'event_name' => 'Care Companions: Hospital Volunteer Program',
                'description' => "Heal Together PH’s hospital-based initiative supporting patients through care and companionship.",
                'long_description' => "
        > **Description:**  
        Heal Together PH invites volunteers to join Care Companions, a hospital volunteer initiative offering care, comfort, and assistance to patients.  

        > **What is the event about?**  
        Volunteers assist patients and staff, offer companionship, and help distribute hygiene kits.  

        > **When and Where?**  
        - **Volunteer Sessions:** Every Saturday, 9:00 AM – 12:00 NN  
        - **Location:** Pasay City General Hospital  
        - **Meet-up Point:** Hospital lobby by 8:45 AM  

        > **Responsibilities:**  
        💬 Patient Support – Offer guidance and comfort  
        🧾 Admin Help – Assist staff  
        🍎 Distribution – Share snacks and kits  

        > **SDGs:**  
        SDG 3 – Good Health and Well-being  
        SDG 10 – Reduced Inequalities  
        SDG 17 – Partnerships for the Goals
                ",
                'category' => 'Health',
                'event_date' => '2025-11-23',
                'start_time' => '09:00:00',
                'end_time' => '12:00:00',
                'location' => 'Pasay City General Hospital',
                'max_volunteers' => 40,
                'registered_count' => 0,
                'status' => 'upcoming',
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'organization_id' => $organizationId,
                'event_name' => 'Tindahan ng Pag-asa: Pop-up Livelihood Fair',
                'description' => "Bayanihan Hands’ pop-up livelihood fair empowering low-income families through entrepreneurship.",
                'long_description' => "
        > **Description:**  
        Help families build sustainable futures with Bayanihan Hands’ Tindahan ng Pag-asa, a pop-up fair featuring handmade goods and workshops.  

        > **What is the event about?**  
        A community-based fair for entrepreneurship and skill-building. Volunteers help manage booths, workshops, and logistics.  

        > **When and Where?**  
        - **Event Dates:** November 10–15, 2025  
        - **Time:** 9:00 AM – 1:00 PM  
        - **Location:** Barangay Hall Grounds, Brgy. Bagong Silang, Caloocan City  
        - **Meet-up Point:** Barangay Hall entrance by 8:30 AM  

        > **Responsibilities:**  
        🛍️ Booth Support – Setup and assist vendors  
        📣 Workshop Team – Help facilitators  
        🧾 Logistics – Registration and clean-up  

        > **SDGs:**  
        SDG 8 – Decent Work and Economic Growth  
        SDG 1 – No Poverty  
        SDG 10 – Reduced Inequalities
                ",
                'category' => 'Livelihood',
                'event_date' => '2025-11-10',
                'start_time' => '09:00:00',
                'end_time' => '13:00:00',
                'location' => 'Barangay Hall Grounds, Brgy. Bagong Silang, Caloocan City',
                'max_volunteers' => 80,
                'registered_count' => 0,
                'status' => 'upcoming',
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ];
        DB::table('events')->insert($events);

        // --- EVENT IMAGES ---
        $eventIds = DB::table('events')->pluck('event_id')->toArray();

        $eventImages = [
            ['event_id' => $eventIds[0], 'image_url' => 'events/listing1.jpg', 'is_primary' => true, 'uploaded_at' => $now],
            ['event_id' => $eventIds[1], 'image_url' => 'events/listing2.jpg', 'is_primary' => true, 'uploaded_at' => $now],
            ['event_id' => $eventIds[2], 'image_url' => 'events/listing3.jpg', 'is_primary' => true, 'uploaded_at' => $now],
            ['event_id' => $eventIds[3], 'image_url' => 'events/listing4.jpg', 'is_primary' => true, 'uploaded_at' => $now],
            ['event_id' => $eventIds[4], 'image_url' => 'events/listing5.jpg', 'is_primary' => true, 'uploaded_at' => $now],
        ];
        DB::table('event_images')->insert($eventImages);

    }
}
