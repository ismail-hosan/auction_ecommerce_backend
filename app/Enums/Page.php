<?php declare(strict_types=1);

namespace App\Enums;

use BenSampo\Enum\Enum;

/**
 * @method static static OptionOne()
 * @method static static OptionTwo()
 * @method static static OptionThree()
 */
final class Page extends Enum
{
    const HomePage = 'home_page';

    const AboutPage = 'about_page';

    const ContactPage = 'contact_page';
    const BusinessPage = 'business_page';

}
