<?php

namespace App\Http\Controllers;

use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;

class PDFController extends Controller
{
    public function downloadCV()
    {
        $data = [
            'name' => 'Wycliffe Oganga',
            'title' => 'Senior Full-Stack Developer',
            'email' => 'ogangawycky@gmail.com',
            'phone' => '+254 718 448 208',
            'location' => 'Nairobi, Kenya',
            'linkedin' => 'https://www.linkedin.com/in/oganga-wycliffe-42a23161/',
            'github' => 'https://github.com/ogangawycky',
            'years_experience' => '8+',
            'projects_count' => '25+',
            'users_count' => '100k+',
            'summary' => 'A senior and highly skilled Full-Stack Developer with over 8 years of professional experience in web application development, from design to deployment. Proven expertise in building responsive, secure, and optimized web platforms using Laravel, Vue.js, and modern technologies.',
            'experience' => [
                [
                    'title' => 'Senior Full-Stack Developer',
                    'company' => 'Westminister Pay',
                    'period' => '2024 - Present',
                    'description' => 'Develop and maintain payment gateways for local and international remittance platforms. Key projects include Health Pay portal, Emaal UK, H-Cash, WM-Payment Gateway, Recruiters Africa, and Emaal Coin.',
                    'achievements' => [
                        'Built payment platforms serving Kenya and Ethiopia markets',
                        'Integrated multiple payment gateways with RESTful APIs',
                        'Led development of 5+ production applications'
                    ]
                ],
                [
                    'title' => 'Senior Web Developer',
                    'company' => 'Aubrey Africa Group',
                    'period' => '2022 - 2024',
                    'description' => 'Led development team in optimizing websites and web applications, including lottery platforms.',
                    'achievements' => [
                        'Reduced manual errors by 70% through automated reporting',
                        'Implemented payment gateway integration for MyLotto Kenya',
                        'Managed SSL, DNS, and hosting configurations'
                    ]
                ]
            ],
            'skills' => [
                'Laravel', 'Vue.js', 'React', 'PHP', 'JavaScript', 'TypeScript',
                'Node.js', 'MySQL', 'PostgreSQL', 'RESTful APIs', 'Payment Gateways',
                'WordPress', 'Docker', 'AWS', 'Git', 'Tailwind CSS', 'Bootstrap'
            ],
            'projects' => [
                ['name' => 'Health Pay Portal', 'description' => 'Healthcare payment platform for Ethiopia'],
                ['name' => 'Emaal UK', 'description' => 'International remittance platform for UK payments'],
                ['name' => 'H-Cash', 'description' => 'Local payment gateway for Ethiopia'],
                ['name' => 'WM Payment Gateway', 'description' => 'Payment gateway for Kenya local payments'],
                ['name' => 'Recruiters Africa', 'description' => 'Full-featured recruitment portal'],
                ['name' => 'MyLotto Kenya', 'description' => 'Lottery platform with payment integration'],
                ['name' => 'Emaal Coin', 'description' => 'Cryptocurrency trading platform'],
                ['name' => 'Emaal', 'description' => 'Corporate website for financial services']
            ],
            'education' => [
                ['degree' => 'Bachelor of Science in Information Technology', 'school' => 'Masinde Muliro University of Science and Technology', 'year' => '2012-2016'],
                ['degree' => 'High School Diploma', 'school' => 'Riokindo High School', 'year' => '2007-2011']
            ]
        ];
        
        $pdf = Pdf::loadView('pdf.cv', $data);
        $pdf->setPaper('A4', 'portrait');
        
        return $pdf->download('Wycliffe_Oganga_CV.pdf');
    }
}