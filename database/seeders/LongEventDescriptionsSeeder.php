<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LongEventDescriptionsSeeder extends Seeder
{
    public function run(): void
    {
        $longDescriptions = [

            'Green Steps: Urban Restoration and Eco-Awareness Drive' => <<<TEXT
Join us in taking Green Steps toward a more sustainable Metro Manila! EcoHope PH, a youth-led environmental organization, is launching a weekend reforestation and eco-awareness campaign in Quezon City. This initiative aims to restore green spaces and educate communities about sustainable living — one tree and one conversation at a time.

We’re calling on passionate volunteers to help us plant, teach, and inspire. Whether you're into hands-on work or community engagement, there’s a role for you in this movement.

---

**What is the event about?**
Green Steps is a weekend volunteering initiative by EcoHope PH focused on urban reforestation and environmental education. Volunteers will help plant native trees and conduct eco-awareness activities with local residents and youth. The goal is to promote sustainability, restore biodiversity, and empower communities to take action for the environment — starting right here in Metro Manila.

**When and Where**
📅 Event Date: Saturday, November 16, 2025  
🕗 Time: 8:00 AM – 12:00 NN  
📍 Location: Barangay Escopa III, Project 4, Quezon City  
📌 Meet-up Point: Barangay Escopa III Covered Court

**Volunteer Teams**
🌳 Tree Planting Team – Assist in digging, planting, and watering native tree seedlings  
📚 Eco-Education Team – Facilitate talks and games about sustainability for kids and residents  
📦 Logistics Team – Help with setup, registration, and clean-up  

**SDGs Targeted**
✅ SDG 13 – Climate Action  
✅ SDG 15 – Life on Land  
✅ SDG 11 – Sustainable Cities and Communities
TEXT,

            'Read & Rise: Weekend Literacy Program' => <<<TEXT
Be a changemaker in your own city! BrightFutures Org invites you to join the Read & Rise weekend reading sessions in Metro Manila — a literacy initiative providing free materials and mentorship for underprivileged children.

---

**What is the event about?**
Read & Rise is a weekend literacy program by BrightFutures Org that uplifts underprivileged children through guided reading sessions, storytelling, and mentorship. Volunteers help children improve comprehension and confidence while promoting a lifelong love of learning.

**When and Where**
📅 Every Saturday, 9:00 AM – 11:30 AM  
📍 Barangay Addition Hills Community Center, Mandaluyong City  
📌 Meet-up Point: Front gate at 8:45 AM  

**Volunteer Roles**
📖 Facilitate small-group reading circles  
📚 Distribute storybooks and materials  
🤝 Encourage participation and comprehension  

**SDGs Targeted**
✅ SDG 4 – Quality Education  
✅ SDG 10 – Reduced Inequalities  
✅ SDG 1 – No Poverty
TEXT,

            'Kusina at Kabuhayan: Community Outreach Program' => <<<TEXT
Be part of a movement that nourishes both body and future. Bayanihan Hands invites volunteers to join Kusina at Kabuhayan — a weekend outreach program that combines feeding activities with livelihood workshops for low-income families.

---

**What is the event about?**
Kusina at Kabuhayan provides nutritious meals and hands-on livelihood training for underserved families. Volunteers will help prepare food, assist in workshops (e.g., soap-making, budgeting), and engage with participants to promote empowerment.

**When and Where**
📅 Sunday, November 17, 2025  
🕗 8:00 AM – 12:00 NN  
📍 Barangay 201 Covered Court, Pasay City  

**Volunteer Roles**
🍽️ Feeding Team – Prepare, pack, and distribute meals  
🧵 Workshop Support – Assist facilitators during sessions  
📋 Logistics – Manage setup, registration, and cleanup  

**SDGs Targeted**
✅ SDG 2 – Zero Hunger  
✅ SDG 8 – Decent Work and Economic Growth  
✅ SDG 10 – Reduced Inequalities
TEXT,

            'Care Companions: Hospital Volunteer Program' => <<<TEXT
Make healing more human. Heal Together PH invites volunteers to join Care Companions — a weekend program focused on supporting patients through care and companionship in hospitals.

---

**What is the event about?**
Care Companions is a hospital volunteer initiative helping patients with non-medical needs. Volunteers assist in patient guidance, offer companionship, and support staff with light tasks to create a compassionate healthcare experience.

**When and Where**
📅 Every Saturday, 9:00 AM – 12:00 NN  
📍 Pasay City General Hospital, Outpatient Wing  
📌 Meet-up Point: Hospital lobby by 8:45 AM  

**Volunteer Roles**
💬 Companionship and patient support  
🧃 Distribute snacks or hygiene kits  
📝 Assist staff with queue organization  

**SDGs Targeted**
✅ SDG 3 – Good Health and Well-being  
✅ SDG 10 – Reduced Inequalities  
✅ SDG 17 – Partnerships for the Goals
TEXT,

            'Tindahan ng Pag-asa: Pop-up Livelihood Fair' => <<<TEXT
Help families build sustainable futures! Bayanihan Hands is launching Tindahan ng Pag-asa, a pop-up livelihood fair that showcases local crafts and offers entrepreneurship workshops for low-income families.

---

**What is the event about?**
Tindahan ng Pag-asa empowers communities through skill-building and entrepreneurship. Volunteers support pop-up stalls, mini livelihood workshops, and assist in event coordination to promote income generation and inclusivity.

**When and Where**
📅 November 10–15, 2025  
🕘 9:00 AM – 1:00 PM  
📍 Barangay Hall Grounds, Brgy. Bagong Silang, Caloocan City  

**Volunteer Roles**
🛍️ Booth Support – Help vendors set up stalls  
📣 Workshop Assistance – Support facilitators  
🧾 Logistics – Manage registration and flow  

**SDGs Targeted**
✅ SDG 8 – Decent Work and Economic Growth  
✅ SDG 1 – No Poverty  
✅ SDG 10 – Reduced Inequalities
TEXT,
        ];

        foreach ($longDescriptions as $eventName => $description) {
            DB::table('events')
                ->where('event_name', $eventName)
                ->update(['long_description' => $description]);
        }
    }
}
