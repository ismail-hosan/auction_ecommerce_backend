<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class Section extends Enum
{
    //Home-page
    const HomeSection = 'home_section';

    const BannerSection = 'banner_section';
    const DifferenceSection = 'difference_section';
    const AboutSection = 'about_section';

    const ProcessSection  = 'process_section';

    const GetInTouchSection = 'get_in_touch_section';

    const ConfidenceSection = 'confidence_section';

    const HowItWorksSection = 'how_it_works_section';

    const BookNowSection = 'book_now_section';
    const ContactSection = 'contact_section';

    const ServiceSection = 'service_section';

    const TestimonialSection = 'testimonial_section';

    const InsightSection = 'insight_section';

}
