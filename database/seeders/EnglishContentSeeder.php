<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\Faq;
use App\Models\JobOffer;
use App\Models\Service;
use App\Models\Testimonial;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

/**
 * Version anglaise du contenu d'origine (services, marques, avis, FAQ, offres).
 *
 * Ne remplit que les colonnes _en encore vides : une traduction saisie dans
 * l'administration n'est jamais écrasée. Appelé par DatabaseSeeder et par la
 * migration de reprise, pour que la production en profite au déploiement.
 */
class EnglishContentSeeder extends Seeder
{
    private const SERVICE_FOOTER = "\n\nThe work is done at our shop in Douala or wherever your vehicle is, with our key-cutting machines, programming tools and a stock of blank keys. The price is quoted in FCFA before we start, and you only pay once you have tried the key.\n\nOne-month warranty on every key, extendable to twelve months.";

    public function run(): void
    {
        $this->services();
        $this->brands();
        $this->testimonials();
        $this->faqs();
        $this->jobOffers();
    }

    private function services(): void
    {
        $services = [
            'cle-voiture-perdue' => ['Replacement of all keys', 'Not a single key left for your car? We make a new one from the vehicle itself, with no spare needed.'],
            'cle-camion-perdue' => ['Truck and bus keys', 'Rigid trucks, tractor units, minibuses: we get your work vehicle back on the road, at your depot or in our workshop.'],
            'cle-moto-perdue' => ['Motorbike and tricycle keys', 'Motorbike, scooter or tricycle stuck without a key: we cut and program a brand-new one.'],
            'ouverture-vehicule-sans-cle' => ['Keyless vehicle opening', 'Keys locked inside? We open your vehicle cleanly, without any damage.'],
            'programmation-cle-automobile' => ['Key programming', 'Key that opens but no longer starts the car, remote that stopped working: we reprogram it with our diagnostic tools.'],
            'reparation-telecommande-voiture' => ['Remote key repair', 'Cracked shell, worn buttons, flat battery or tired circuit: we bring your key back to life.'],
            'diagnostic-auto-voiture' => ['Immobiliser diagnosis', 'Key not recognised, immobiliser light on, car won’t start: we read the immobiliser system before making or reprogramming the key.'],
        ];

        foreach ($services as $slug => [$title, $excerpt]) {
            $this->fill(Service::where('slug', $slug)->first(), [
                'title_en' => $title,
                'excerpt_en' => $excerpt,
                'content_en' => $excerpt.self::SERVICE_FOOTER,
            ]);
        }
    }

    private function brands(): void
    {
        Brand::query()->whereNull('description_en')->each(function (Brand $brand): void {
            $this->fill($brand, [
                'description_en' => "Copying, programming and replacement of {$brand->name} keys in Douala, with diagnostic tools compatible with the {$brand->name} immobiliser.",
            ]);
        });
    }

    private function testimonials(): void
    {
        $testimonials = [
            'Jean-Paul Mbarga' => 'Lost the key to my Corolla on a Sunday evening: the technician came to Bonapriso in under an hour and made me a programmed key right in front of me. Flawless service.',
            'Aïcha Bello' => 'Spare remote key for my RAV4 made at the shop in 30 minutes, at the price I was quoted. Far cheaper than the dealership.',
            'Serge Nkoulou' => 'My keys were locked in the boot of my Prado. Opened without a single scratch, and everything was clearly explained. Highly recommended.',
            'Carine Ewane' => 'My Hilux key had snapped in two: new shell, new blade cut and programming the same day. Fast and tidy work.',
            'Patrick Fotso' => 'We run a fleet of pick-ups: CAMER AUTO KEY remakes all our lost keys and programs the spares. Responsive and reliable.',
        ];

        foreach ($testimonials as $name => $content) {
            $this->fill(Testimonial::where('name', $name)->first(), ['content_en' => $content]);
        }
    }

    private function faqs(): void
    {
        $faqs = [
            'Quel est le prix d’une clé de voiture ?' => ['How much does a car key cost?', 'Copying a mechanical key starts at 25,000 FCFA. The amount depends on the vehicle, the key type and the range you choose; it is always confirmed before we start.'],
            'Peut-on faire une clé si je n’ai plus l’ancienne ?' => ['Can you make a key if I no longer have the old one?', 'Yes. We read the vehicle’s data to cut and program a brand-new key, then we can erase the lost keys from the vehicle’s memory.'],
            'Combien de temps faut-il ?' => ['How long does it take?', 'At the shop, copying a key often takes around thirty minutes. For a call-out, the time depends on the neighbourhood and traffic: we give you an arrival time over the phone.'],
            'Comment se passe le paiement ?' => ['How does payment work?', 'Nothing to pay when you make the request. You pay after trying the key: Orange Money, MTN Mobile Money, cash or bank card.'],
            'Que dois-je présenter ?' => ['What do I need to show?', 'The vehicle registration document and an ID in the same name. Without these documents we do not make keys: it is a protection against theft.'],
            'La clé est-elle garantie ?' => ['Is the key guaranteed?', 'Yes, one month on every key. You can choose a twelve-month warranty when you make your request.'],
        ];

        foreach ($faqs as $question => [$questionEn, $answerEn]) {
            $this->fill(Faq::where('question', $question)->first(), ['question_en' => $questionEn, 'answer_en' => $answerEn]);
        }
    }

    private function jobOffers(): void
    {
        $offers = [
            'Mécanicien automobile' => ['Car mechanic', 'Permanent contract', 'Douala – Ndogsimbi', 'The 3K Auto Services garage is strengthening its workshop: servicing, diagnosis and repair of vehicles of all makes.', "Carry out oil changes, servicing and mechanical repairs\nRun electronic diagnostics with the scan tool\nReplace brakes, clutches and suspension parts\nAdvise customers and write job reports", "Driving licence\n4 years of experience\nRecognised training in automotive mechanics"],
            'Électricien automobile' => ['Auto electrician', '6-month fixed-term contract', 'Douala – Ndogsimbi', 'Diagnosis and repair of electrical circuits, installation of alarms, GPS trackers and reversing cameras.', "Diagnose electrical and electronic faults\nInstall alarms, GPS trackers, cameras and screens\nRepair wiring looms, starters and alternators", "2 years of experience in automotive electrics\nConfident with a multimeter and a diagnostic tool"],
            'Technicien clés et programmation' => ['Key and programming technician', 'Permanent contract', 'Douala – Akwa', 'Cutting, coding and programming keys for cars, trucks and two-wheelers, at the shop and on call-outs.', "Cut blades on an electronic machine\nProgram transponders, remotes and keyless keys\nVisit customers to open vehicles and duplicate keys", "Experience in automotive locksmithing or vehicle electronics\nThorough and customer-focused\nMotorbike or car licence a plus"],
            'Technicien intervenant à Yaoundé' => ['Field technician in Yaoundé', 'Contractor', 'Yaoundé', 'You carry out CAMER AUTO KEY call-outs in Yaoundé and the surrounding area, using our tracking tool.', "Receive and handle requests in the Yaoundé area\nCarry out key copies, programming and vehicle openings on site\nUpdate the progress of each job", "Your own programming equipment\nAvailability, including for emergencies\nBased in Yaoundé"],
        ];

        foreach ($offers as $title => [$titleEn, $contract, $location, $summary, $description, $requirements]) {
            $this->fill(JobOffer::where('slug', Str::slug($title))->first(), [
                'title_en' => $titleEn,
                'contract_type_en' => $contract,
                'location_en' => $location,
                'summary_en' => $summary,
                'description_en' => $description,
                'requirements_en' => $requirements,
            ]);
        }
    }

    /**
     * @param  array<string, string>  $translations
     */
    private function fill(?Model $record, array $translations): void
    {
        if (! $record) {
            return;
        }

        $missing = array_filter($translations, fn (string $value, string $column): bool => blank($record->getAttribute($column)), ARRAY_FILTER_USE_BOTH);

        if ($missing !== []) {
            $record->forceFill($missing)->save();
        }
    }
}
