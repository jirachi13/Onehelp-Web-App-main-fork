<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Event;

class EventsTableSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'event_name' => 'Green Steps: Urban Restoration and Eco-Awareness Drive',
                'location' => 'Barangay Escopa III, Project 4, Quezon City',
                'event_date' => '2025-11-16',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'short_description' => 'Join EcoHope PH in a weekend reforestation and eco-awareness campaign to promote sustainability in Metro Manila.',
                'description' => "Join us in taking Green Steps toward a more sustainable Metro Manila! EcoHope PH, a youth-led environmental organization, is launching a weekend reforestation and eco-awareness campaign in Quezon City. This initiative aims to restore green spaces and educate communities about sustainable living — one tree and one conversation at a time.

Green Steps is a weekend volunteering initiative by EcoHope PH focused on urban reforestation and environmental education. Volunteers will help plant native trees and conduct eco-awareness activities with local residents and youth. The goal is to promote sustainability, restore biodiversity, and empower communities to take action for the environment.

📅 Date: Saturday, November 16, 2025
⏰ Time: 8:00 AM – 12:00 NN
📍 Location: Barangay Escopa III, Project 4, Quezon City
📞 Contact: ecohopeph@gmail.com | 0917-123-4567",
            ],
            [
                'event_name' => 'Read & Rise: Weekend Literacy Program',
                'location' => 'Barangay Addition Hills Community Center, Mandaluyong City',
                'event_date' => '2025-11-22',
                'start_time' => '09:00',
                'end_time' => '11:30',
                'short_description' => 'Help BrightFutures Org uplift underprivileged children through reading sessions and educational support.',
                'description' => "Be a changemaker in your own city! BrightFutures Org, a nonprofit committed to improving literacy among underprivileged children, invites you to join the Read & Rise weekend reading sessions in Metro Manila.

Read & Rise is a weekend literacy program aimed at helping children build confidence and a love of learning through guided reading and storytelling sessions.

📅 Every Saturday, 9:00 AM – 11:30 AM
📍 Barangay Addition Hills Community Center, Mandaluyong City
📞 Contact: brightfutures.ph@gmail.com | 0917-654-3210",
            ],
            [
                'event_name' => 'Kusina at Kabuhayan: Community Outreach Program',
                'location' => 'Barangay 201 Covered Court, Pasay City',
                'event_date' => '2025-11-17',
                'start_time' => '08:00',
                'end_time' => '12:00',
                'short_description' => 'Join Bayanihan Hands in a feeding and livelihood training program empowering low-income families.',
                'description' => "Be part of a movement that nourishes both body and future. Bayanihan Hands invites volunteers to join Kusina at Kabuhayan — a weekend outreach program in Metro Manila that combines feeding activities with livelihood workshops.

📅 Date: Sunday, November 17, 2025
⏰ Time: 8:00 AM – 12:00 NN
📍 Location: Barangay 201 Covered Court, Pasay City
📞 Contact: bayanihanhands@gmail.com | 0918-765-4321",
            ],
            [
                'event_name' => 'Care Companions: Hospital Volunteer Program',
                'location' => 'Pasay City General Hospital',
                'event_date' => '2025-11-23',
                'start_time' => '09:00',
                'end_time' => '12:00',
                'short_description' => 'Support patients in public hospitals through companionship and practical help.',
                'description' => "Make healing more human. Heal Together PH invites volunteers to join the Care Companions program — a hospital-based volunteer effort offering support and assistance to patients.

📅 Every Saturday, 9:00 AM – 12:00 NN
📍 Outpatient Wing, Pasay City General Hospital
📞 Contact: healtogetherph@gmail.com | 0917-456-7890",
            ],
            [
                'event_name' => 'Tindahan ng Pag-asa: Pop-up Livelihood Fair',
                'location' => 'Barangay Hall Grounds, Brgy. Bagong Silang, Caloocan City',
                'event_date' => '2025-11-10',
                'start_time' => '09:00',
                'end_time' => '13:00',
                'short_description' => 'Help organize a pop-up livelihood fair supporting local families and entrepreneurs.',
                'description' => "Help families build sustainable futures! Bayanihan Hands is launching Tindahan ng Pag-asa, a pop-up livelihood fair that supports low-income families through skill-building and small business training.

📅 November 10–15, 2025
⏰ Time: 9:00 AM – 1:00 PM
📍 Barangay Hall Grounds, Brgy. Bagong Silang, Caloocan City
📞 Contact: bayanihanhands@gmail.com | 0918-765-4321",
            ],
        ];

        foreach ($events as $event) {
            Event::create($event);
        }
    }
}
