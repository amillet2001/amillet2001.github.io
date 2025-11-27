<?php
class ContentManager {
    private $contentFile = 'data/content.json';
    
    public function getContent() {
        if (!file_exists($this->contentFile)) {
            return $this->getDefaultContent();
        }
        
        $content = json_decode(file_get_contents($this->contentFile), true);
        if (json_last_error() !== JSON_ERROR_NONE) {
            return $this->getDefaultContent();
        }
        
        return $content;
    }
    
    private function getDefaultContent() {
        return [
            'homepage' => [
                'hero_title' => 'Matatag na Edukasyon, Matatag na Kinabukasan.',
                'hero_subtitle' => 'Through dedication and hard work',
                'hero_image' => 'images/homepage1.jpg',
                'mission' => 'To provide quality and inclusive education that empowers students with knowledge, skills, and values necessary to thrive as responsible citizens and future leaders in a rapidly changing world.',
                'vision' => 'To be a center of excellence in education, fostering innovation, integrity, and lifelong learning to build a globally competitive and compassionate community of learners.',
                'core_values' => [
                    'Integrity – Acting with honesty and responsibility at all times.',
                    'Excellence – Striving for the highest quality in learning and service.',
                    'Innovation – Encouraging creativity and adaptability.',
                    'Respect – Valuing diversity and promoting inclusivity.',
                    'Service – Committing to uplift the community and nation.'
                ],
                'facts' => [
                    'years_excellence' => '15+',
                    'graduates' => '5,000+',
                    'teachers' => '100+',
                    'projects' => '50+'
                ]
            ],
            'about' => [
                'title' => 'WHO ARE WE?',
                'hero_image' => 'images/about.jpg',
                'history' => [
                    [
                        'year' => '1950 - Foundation',
                        'description' => 'The school was established in 1950, starting with just 50 students and 5 teachers.'
                    ],
                    [
                        'year' => '1975 - Expansion',
                        'description' => 'New classrooms and science labs were added to accommodate growing student numbers.'
                    ],
                    [
                        'year' => '1990 - First Accreditation',
                        'description' => 'The school achieved its first national accreditation for academic excellence.'
                    ],
                    [
                        'year' => '2005 - Technology Integration',
                        'description' => 'Computers and internet facilities were introduced to enhance learning experiences.'
                    ],
                    [
                        'year' => '2020 - Modernization',
                        'description' => 'The school modernized its campus with eco-friendly buildings and smart classrooms.'
                    ]
                ],
                'org_chart' => [
                    'principal' => 'images/orgpics/Slide30.PNG',
                    'principal_name' => 'Principal',
                    'principal_position' => 'School Principal',
                    'principal_description' => '',
                    'head_teacher' => 'images/orgpics/Slide31.PNG',
                    'head_teacher_name' => 'Head Teacher',
                    'head_teacher_position' => 'Head Teacher',
                    'head_teacher_description' => '',
                    'departments' => [
                        [
                            'name' => 'Junior High School',
                            'head_name' => 'JHS Department Head',
                            'head_position' => 'Department Head',
                            'head_image' => 'images/orgpics/Slide1.PNG',
                            'head_description' => '',
                            'teachers' => $this->getDefaultJHSTeachers()
                        ],
                        [
                            'name' => 'Senior High School',
                            'head_name' => 'SHS Department Head',
                            'head_position' => 'Department Head',
                            'head_image' => 'images/orgpics/Slide2.PNG',
                            'head_description' => '',
                            'teachers' => $this->getDefaultSHSTeachers()
                        ]
                    ]
                ]
            ],
            'programs' => [
                'title' => 'OUR ACADEMIC OFFERINGS',
                'subtitle' => 'Providing diverse programs to shape lifelong learners and future leaders.',
                'hero_image' => 'images/programs.jpg',
                'offerings' => [
                    [
                        'name' => 'Junior High School',
                        'description' => 'Comprehensive foundational education from Grade 7 to Grade 10, equipping learners with essential skills in literacy, numeracy, science, and arts.'
                    ],
                    [
                        'name' => 'Senior High School - Academic Track',
                        'description' => 'ABM – Accountancy, Business, and Management<br>HUMSS – Humanities and Social Sciences<br>STEM – Science, Technology, Engineering, and Mathematics'
                    ],
                    [
                        'name' => 'Senior High School - TVL Track',
                        'description' => 'Industrial Arts - Electrical Installation and Maintenance (IA-EIM)<br>Home Economics (HE)<br>Information and Communications Technology (ICT)'
                    ],
                    [
                        'name' => 'Special Journalism Program',
                        'description' => 'Developing communication skills, critical thinking, and responsible journalism for the next generation of media practitioners.'
                    ],
                    [
                        'name' => 'Accelerated Learning System (ALS)',
                        'description' => 'An alternative education program for out-of-school youth and adults, enabling them to complete basic and secondary education flexibly.'
                    ]
                ]
            ],
            'news' => [
                'title' => 'NEWS AND EVENTS',
                'subtitle' => 'Latest Updates from Our Facebook Page',
                'hero_image' => 'images/news.jpg',
                'articles' => [
                    [
                        'title' => '3-Star WinS Recognition',
                        'content' => 'Padapada National High School has been recognized as the only 3-Star-rated school in Santa Ignacia under the Department of Education\'s Water, Sanitation, and Hygiene in Schools (WinS) Program.',
                        'date' => '2023-10-15',
                        'image' => 'images/achievement1.jpg'
                    ],
                    [
                        'title' => 'Special Program in Journalism',
                        'content' => 'Aiming for the full implementation of one of the school\'s new special programs: SPJ (Special Program in Journalism), regional approval was finally achieved through final validation.',
                        'date' => '2023-10-10',
                        'image' => 'images/achievement2.jpg'
                    ],
                    [
                        'title' => 'Finalist - Mega Secondary School Category',
                        'content' => 'Padapada National High School proudly stands tall as one of the 2025 Division Brigada Eskwela Best Implementing School Finalists – Mega Category!',
                        'date' => '2023-10-05',
                        'image' => 'images/achievement3.jpg'
                    ]
                ]
            ],
            'contact' => [
                'title' => 'CONTACT US',
                'hero_image' => 'images/contact.jpg',
                'school_name' => 'Padapada National High School',
                'address' => 'Padapada, Santa Ignacia, Tarlac, Tarlac, Philippines',
                'phone' => '(045) 925 4749',
                'email' => '300978.padapadanhs@deped.gov.ph',
                'website' => 'www.padapadanhs.edu.ph',
                'maps_embed' => '<iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3859.136717784075!2d120.5076828!3d15.5598221!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3396b3f8f8e783bb%3A0xfedee900380add5f!2sPadapada%20National%20High%20School!5e0!3m2!1sen!2sph!4v1695912345678!5m2!1sen!2sph" width="100%" height="400" style="border:0; border-radius:15px; box-shadow:0 5px 20px rgba(0,0,0,0.3);" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>'
            ],
            'forms' => [
                'title' => 'DOWNLOAD OUR FORMS',
                'hero_image' => 'images/forms.jpg',
                'documents' => [
                    [
                        'name' => 'SF 1 – Register',
                        'description' => 'Daily attendance and enrollment record.',
                        'file' => 'forms/sf1.pdf'
                    ],
                    [
                        'name' => 'SF 2 – Daily Attendance',
                        'description' => 'Daily attendance of learners.',
                        'file' => 'forms/sf2.pdf'
                    ],
                    [
                        'name' => 'SF 3 – Books Issued and Returned',
                        'description' => 'Record of library books issued and returned.',
                        'file' => 'forms/sf3.pdf'
                    ],
                    [
                        'name' => 'SF 4 – Monthly Learner Movements and Attendance',
                        'description' => 'Monthly record of learner movements and attendance.',
                        'file' => 'forms/sf4.pdf'
                    ],
                    [
                        'name' => 'SF 5 – Report on Promotion and Learning Progress & Achievement',
                        'description' => 'Report on learners\' promotion and academic progress.',
                        'file' => 'forms/sf5.pdf'
                    ],
                    [
                        'name' => 'SF 6 – Summarized Report on Promotion and Learning Progress & Achievement',
                        'description' => 'Summarized report on learners\' academic progress.',
                        'file' => 'forms/sf6.pdf'
                    ],
                    [
                        'name' => 'SF 7 – School Personnel Assignment List and Basic Profile',
                        'description' => 'List of school personnel assignments and profiles.',
                        'file' => 'forms/sf7.pdf'
                    ],
                    [
                        'name' => 'SF 8 – School Form 8',
                        'description' => 'Additional school form related to learner information.',
                        'file' => 'forms/sf8.pdf'
                    ],
                    [
                        'name' => 'SF 9 – Report Card',
                        'description' => 'Official report card for learners.',
                        'file' => 'forms/sf9.pdf'
                    ],
                    [
                        'name' => 'SF 10 – Learner\'s Permanent Record',
                        'description' => 'Permanent record of learner\'s academic history.',
                        'file' => 'forms/sf10.pdf'
                    ]
                ]
            ],
            'portals' => [
                'title' => 'OUR PORTALS',
                'hero_image' => 'images/portals.jpg',
                'faculty_url' => 'faculty-portal.php',
                'faculty_desc' => 'Access faculty resources, schedules, and administrative tools.',
                'student_url' => 'student-portal.php',
                'student_desc' => 'Access grades, assignments, and school resources.'
            ],
            'media' => [
                'images' => [
                    'images/homepage1.jpg',
                    'images/about.jpg',
                    'images/programs.jpg',
                    'images/news.jpg',
                    'images/contact.jpg',
                    'images/forms.jpg',
                    'images/portals.jpg',
                    'images/achievement1.jpg',
                    'images/achievement2.jpg',
                    'images/achievement3.jpg',
                    'images/orgpics/Slide30.PNG',
                    'images/orgpics/Slide31.PNG',
                    'images/orgpics/Slide1.PNG',
                    'images/orgpics/Slide2.PNG',
                    'images/orgpics/Slide3.PNG',
                    'images/orgpics/Slide4.PNG',
                    'images/orgpics/Slide5.PNG',
                    'images/orgpics/Slide6.PNG',
                    'images/orgpics/Slide7.PNG',
                    'images/orgpics/Slide8.PNG',
                    'images/orgpics/Slide9.PNG',
                    'images/orgpics/Slide10.PNG',
                    'images/orgpics/Slide11.PNG',
                    'images/orgpics/Slide12.PNG',
                    'images/orgpics/Slide13.PNG',
                    'images/orgpics/Slide14.PNG',
                    'images/orgpics/Slide16.PNG',
                    'images/orgpics/Slide17.PNG',
                    'images/orgpics/Slide18.PNG',
                    'images/orgpics/Slide19.PNG',
                    'images/orgpics/Slide20.PNG',
                    'images/orgpics/Slide21.PNG',
                    'images/orgpics/Slide22.PNG',
                    'images/orgpics/Slide23.PNG',
                    'images/orgpics/Slide24.PNG',
                    'images/orgpics/Slide25.PNG',
                    'images/orgpics/Slide26.PNG',
                    'images/orgpics/Slide27.PNG',
                    'images/orgpics/Slide28.PNG'
                ]
            ],
            'stats' => [
                'total_changes' => 53
            ],
            'activity' => [
                [
                    'page' => 'About Us',
                    'action' => 'Updated organizational chart and faculty',
                    'date' => 'Nov 26, 11:27 AM'
                ],
                [
                    'page' => 'About Us',
                    'action' => 'Updated organizational chart and faculty',
                    'date' => 'Nov 26, 11:15 AM'
                ],
                [
                    'page' => 'About Us',
                    'action' => 'Updated organizational chart and faculty',
                    'date' => 'Nov 26, 9:09 AM'
                ],
                [
                    'page' => 'About Us',
                    'action' => 'Updated organizational chart and faculty',
                    'date' => 'Nov 26, 9:06 AM'
                ],
                [
                    'page' => 'About Us',
                    'action' => 'Updated content and images',
                    'date' => 'Nov 26, 9:05 AM'
                ]
            ]
        ];
    }
    
    private function getDefaultJHSTeachers() {
        $teachers = [];
        for ($i = 1; $i <= 14; $i++) {
            $teachers[] = [
                'name' => 'JHS Teacher ' . $i,
                'position' => 'Teacher',
                'description' => 'Junior High School Teacher',
                'image' => 'images/orgpics/Slide' . $i . '.PNG',
                'status' => 'active'
            ];
        }
        return $teachers;
    }
    
    private function getDefaultSHSTeachers() {
        $teachers = [];
        for ($i = 1; $i <= 13; $i++) {
            $teachers[] = [
                'name' => 'SHS Teacher ' . $i,
                'position' => 'Teacher',
                'description' => 'Senior High School Teacher',
                'image' => 'images/orgpics/Slide' . ($i + 15) . '.PNG',
                'status' => 'active'
            ];
        }
        return $teachers;
    }
    
    public function updateHomepage($data, $files) {
        $content = $this->getContent();
        
        // Handle hero section
        $content['homepage']['hero_title'] = $data['hero_title'] ?? '';
        $content['homepage']['hero_subtitle'] = $data['hero_subtitle'] ?? '';
        $content['homepage']['hero_image'] = $this->handleFileUpload(
            $files['hero_image'] ?? null, 
            $content['homepage']['hero_image'],
            'homepage'
        );
        
        // Handle mission, vision, values
        $content['homepage']['mission'] = $data['mission'] ?? '';
        $content['homepage']['vision'] = $data['vision'] ?? '';
        $content['homepage']['core_values'] = $data['core_values'] ?? [];
        
        // Handle facts
        $content['homepage']['facts']['years_excellence'] = $data['years_excellence'] ?? '';
        $content['homepage']['facts']['graduates'] = $data['graduates'] ?? '';
        $content['homepage']['facts']['teachers'] = $data['teachers'] ?? '';
        $content['homepage']['facts']['projects'] = $data['projects'] ?? '';
        
        $this->saveContent($content);
        $this->logActivity('Homepage', 'Updated content and images');
    }
    
    public function updateAbout($data, $files) {
        $content = $this->getContent();
        
        // Handle about hero section
        $content['about']['title'] = $data['about_title'] ?? '';
        $content['about']['hero_image'] = $this->handleFileUpload(
            $files['about_hero_image'] ?? null, 
            $content['about']['hero_image'],
            'about'
        );
        
        // Handle history timeline
        $content['about']['history'] = [];
        if (isset($data['history_years'])) {
            foreach ($data['history_years'] as $index => $year) {
                if (!empty(trim($year)) && !empty(trim($data['history_descriptions'][$index] ?? ''))) {
                    $content['about']['history'][] = [
                        'year' => trim($year),
                        'description' => trim($data['history_descriptions'][$index] ?? '')
                    ];
                }
            }
        }
        
        // Handle organizational chart with departments - FIXED TEACHER SAVING
        $content['about']['org_chart'] = $this->updateOrgChartWithDepartments($data, $files, $content['about']['org_chart']);
        
        $this->saveContent($content);
        $this->logActivity('About Us', 'Updated timeline and organizational chart');
    }
    
    private function updateOrgChartWithDepartments($data, $files, $currentOrgChart) {
        $orgChart = $currentOrgChart;
        
        // Handle principal
        $orgChart['principal'] = $this->handleFileUpload(
            $files['principal_image'] ?? null, 
            $orgChart['principal'] ?? 'images/orgpics/Slide30.PNG',
            'org_chart'
        );
        $orgChart['principal_name'] = $data['principal_name'] ?? '';
        $orgChart['principal_position'] = $data['principal_position'] ?? '';
        $orgChart['principal_description'] = $data['principal_description'] ?? '';
        
        // Handle head teacher
        $orgChart['head_teacher'] = $this->handleFileUpload(
            $files['head_teacher_image'] ?? null, 
            $orgChart['head_teacher'] ?? 'images/orgpics/Slide31.PNG',
            'org_chart'
        );
        $orgChart['head_teacher_name'] = $data['head_teacher_name'] ?? '';
        $orgChart['head_teacher_position'] = $data['head_teacher_position'] ?? '';
        $orgChart['head_teacher_description'] = $data['head_teacher_description'] ?? '';
        
        // Handle departments - FIXED: Ensure departments array exists
        $orgChart['departments'] = $orgChart['departments'] ?? [];
        
        // Process JHS Department
        $jhsDepartment = [
            'name' => $data['jhs_department_name'] ?? 'Junior High School',
            'head_name' => $data['jhs_head_name'] ?? '',
            'head_position' => $data['jhs_head_position'] ?? '',
            'head_image' => $this->handleFileUpload(
                $files['jhs_head_image'] ?? null,
                $currentOrgChart['departments'][0]['head_image'] ?? 'images/orgpics/Slide1.PNG',
                'org_chart'
            ),
            'head_description' => $data['jhs_head_description'] ?? '',
            'teachers' => []
        ];
        
        // Process JHS Teachers - FIXED: Properly handle array data
        if (isset($data['jhs_teacher_names']) && is_array($data['jhs_teacher_names'])) {
            error_log("Processing " . count($data['jhs_teacher_names']) . " JHS teachers");
            
            foreach ($data['jhs_teacher_names'] as $index => $name) {
                if (!empty(trim($name))) {
                    // Get current teacher image if exists
                    $currentTeacherImage = '';
                    if (isset($currentOrgChart['departments'][0]['teachers'][$index]['image'])) {
                        $currentTeacherImage = $currentOrgChart['departments'][0]['teachers'][$index]['image'];
                    }
                    
                    $teacherImage = $this->handleArrayFileUpload(
                        $files['jhs_teacher_images'] ?? [], 
                        $index, 
                        $currentTeacherImage, 
                        'teachers'
                    );
                    
                    $jhsDepartment['teachers'][] = [
                        'name' => trim($name),
                        'position' => $data['jhs_teacher_positions'][$index] ?? '',
                        'description' => $data['jhs_teacher_descriptions'][$index] ?? '',
                        'image' => $teacherImage,
                        'status' => $data['jhs_teacher_status'][$index] ?? 'active'
                    ];
                    
                    error_log("Saved JHS teacher: " . trim($name));
                }
            }
        }
        
        // Process SHS Department
        $shsDepartment = [
            'name' => $data['shs_department_name'] ?? 'Senior High School',
            'head_name' => $data['shs_head_name'] ?? '',
            'head_position' => $data['shs_head_position'] ?? '',
            'head_image' => $this->handleFileUpload(
                $files['shs_head_image'] ?? null,
                $currentOrgChart['departments'][1]['head_image'] ?? 'images/orgpics/Slide2.PNG',
                'org_chart'
            ),
            'head_description' => $data['shs_head_description'] ?? '',
            'teachers' => []
        ];
        
        // Process SHS Teachers - FIXED: Properly handle array data
        if (isset($data['shs_teacher_names']) && is_array($data['shs_teacher_names'])) {
            error_log("Processing " . count($data['shs_teacher_names']) . " SHS teachers");
            
            foreach ($data['shs_teacher_names'] as $index => $name) {
                if (!empty(trim($name))) {
                    // Get current teacher image if exists
                    $currentTeacherImage = '';
                    if (isset($currentOrgChart['departments'][1]['teachers'][$index]['image'])) {
                        $currentTeacherImage = $currentOrgChart['departments'][1]['teachers'][$index]['image'];
                    }
                    
                    $teacherImage = $this->handleArrayFileUpload(
                        $files['shs_teacher_images'] ?? [], 
                        $index, 
                        $currentTeacherImage, 
                        'teachers'
                    );
                    
                    $shsDepartment['teachers'][] = [
                        'name' => trim($name),
                        'position' => $data['shs_teacher_positions'][$index] ?? '',
                        'description' => $data['shs_teacher_descriptions'][$index] ?? '',
                        'image' => $teacherImage,
                        'status' => $data['shs_teacher_status'][$index] ?? 'active'
                    ];
                    
                    error_log("Saved SHS teacher: " . trim($name));
                }
            }
        }
        
        // Update departments array
        $orgChart['departments'] = [$jhsDepartment, $shsDepartment];
        
        error_log("Final department structure: " . json_encode($orgChart['departments']));
        
        return $orgChart;
    }

    public function updatePrograms($data, $files) {
        $content = $this->getContent();
        
        $content['programs']['title'] = $data['programs_title'] ?? '';
        $content['programs']['subtitle'] = $data['programs_subtitle'] ?? '';
        $content['programs']['hero_image'] = $this->handleFileUpload(
            $files['programs_hero_image'] ?? null, 
            $content['programs']['hero_image'],
            'programs'
        );
        
        // Update program descriptions and images
        if (isset($data['program_names'])) {
            $content['programs']['offerings'] = [];
            foreach ($data['program_names'] as $index => $name) {
                if (!empty(trim($name))) {
                    $content['programs']['offerings'][] = [
                        'name' => $name,
                        'description' => $data['program_descriptions'][$index] ?? '',
                        'image' => $this->handleArrayFileUpload($files['program_images'] ?? [], $index, $content['programs']['offerings'][$index]['image'] ?? '', 'programs')
                    ];
                }
            }
        }
        
        $this->saveContent($content);
        $this->logActivity('Programs', 'Updated content and images');
    }
    
    public function updateNews($data, $files) {
        $content = $this->getContent();
        
        $content['news']['title'] = $data['news_title'] ?? '';
        $content['news']['subtitle'] = $data['news_subtitle'] ?? '';
        $content['news']['hero_image'] = $this->handleFileUpload(
            $files['news_hero_image'] ?? null, 
            $content['news']['hero_image'],
            'news'
        );
        
        // Update news articles
        $content['news']['articles'] = [];
        if (isset($data['article_titles'])) {
            foreach ($data['article_titles'] as $index => $title) {
                if (!empty(trim($title))) {
                    $content['news']['articles'][] = [
                        'title' => $title,
                        'content' => $data['article_contents'][$index] ?? '',
                        'date' => $data['article_dates'][$index] ?? date('Y-m-d'),
                        'image' => $this->handleArrayFileUpload($files['article_images'] ?? [], $index, '', 'news')
                    ];
                }
            }
        }
        
        $this->saveContent($content);
        $this->logActivity('News & Events', 'Updated content and images');
    }
    
    public function updateContact($data, $files) {
        $content = $this->getContent();
        
        // Handle contact hero section
        $content['contact']['title'] = $data['contact_title'] ?? '';
        $content['contact']['hero_image'] = $this->handleFileUpload(
            $files['contact_hero_image'] ?? null, 
            $content['contact']['hero_image'],
            'contact'
        );
        
        // Handle contact information
        $content['contact']['school_name'] = $data['school_name'] ?? '';
        $content['contact']['address'] = $data['address'] ?? '';
        $content['contact']['phone'] = $data['phone'] ?? '';
        $content['contact']['email'] = $data['email'] ?? '';
        $content['contact']['website'] = $data['website'] ?? '';
        $content['contact']['maps_embed'] = $data['maps_embed'] ?? '';
        
        $this->saveContent($content);
        $this->logActivity('Contact', 'Updated contact information');
    }
    
    public function updateForms($data, $files) {
        $content = $this->getContent();
        
        $content['forms']['title'] = $data['forms_title'] ?? '';
        $content['forms']['hero_image'] = $this->handleFileUpload(
            $files['forms_hero_image'] ?? null, 
            $content['forms']['hero_image'],
            'forms'
        );
        
        // Update forms
        $content['forms']['documents'] = [];
        if (isset($data['form_names'])) {
            foreach ($data['form_names'] as $index => $name) {
                if (!empty(trim($name))) {
                    $content['forms']['documents'][] = [
                        'name' => $name,
                        'description' => $data['form_descriptions'][$index] ?? '',
                        'file' => $this->handleArrayFileUpload($files['form_files'] ?? [], $index, '', 'forms')
                    ];
                }
            }
        }
        
        $this->saveContent($content);
        $this->logActivity('Forms', 'Updated content and documents');
    }
    
    public function updatePortals($data, $files) {
        $content = $this->getContent();
        
        $content['portals']['title'] = $data['portals_title'] ?? '';
        $content['portals']['hero_image'] = $this->handleFileUpload(
            $files['portals_hero_image'] ?? null, 
            $content['portals']['hero_image'],
            'portals'
        );
        
        $content['portals']['faculty_url'] = $data['faculty_portal_url'] ?? '';
        $content['portals']['faculty_desc'] = $data['faculty_portal_desc'] ?? '';
        $content['portals']['student_url'] = $data['student_portal_url'] ?? '';
        $content['portals']['student_desc'] = $data['student_portal_desc'] ?? '';
        
        $this->saveContent($content);
        $this->logActivity('Portals', 'Updated content and links');
    }
    
    public function addNewsArticle($data, $files) {
        $content = $this->getContent();
        
        $content['news']['articles'][] = [
            'title' => $data['new_article_title'] ?? 'New Article',
            'content' => $data['new_article_content'] ?? '',
            'date' => $data['new_article_date'] ?? date('Y-m-d'),
            'image' => $this->handleFileUpload($files['new_article_image'] ?? null, '', 'news')
        ];
        
        $this->saveContent($content);
        $this->logActivity('News & Events', 'Added new article');
    }
    
    public function deleteNewsArticle($articleIndex) {
        $content = $this->getContent();
        
        if (isset($content['news']['articles'][$articleIndex])) {
            array_splice($content['news']['articles'], $articleIndex, 1);
            $this->saveContent($content);
            $this->logActivity('News & Events', 'Deleted article');
        }
    }
    
    private function handleFileUpload($file, $currentFile, $folder = '') {
        if ($file && isset($file['tmp_name']) && !empty($file['tmp_name']) && $file['error'] === UPLOAD_ERR_OK) {
            $uploadDir = 'images/' . $folder . '/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = mime_content_type($file['tmp_name']);
            
            if (!in_array($fileType, $allowedTypes)) {
                error_log("Invalid file type: $fileType");
                return $currentFile;
            }
            
            $fileName = time() . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
            $targetFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($file['tmp_name'], $targetFile)) {
                // Add to media library
                $content = $this->getContent();
                if (!in_array($targetFile, $content['media']['images'])) {
                    $content['media']['images'][] = $targetFile;
                    $this->saveContent($content);
                }
                
                error_log("Successfully uploaded file: $targetFile");
                return $targetFile;
            } else {
                error_log("Failed to move uploaded file: " . $file['tmp_name']);
            }
        } else {
            // Log why file wasn't processed
            if (!isset($file['tmp_name'])) {
                error_log("No file uploaded, using current file: $currentFile");
            } elseif ($file['error'] !== UPLOAD_ERR_OK) {
                error_log("Upload error: " . $file['error']);
            }
        }
        
        return $currentFile;
    }
    
    private function handleArrayFileUpload($files, $index, $currentFile, $folder = '') {
        // Check if file exists and was uploaded successfully
        if (isset($files['tmp_name'][$index]) && 
            !empty($files['tmp_name'][$index]) && 
            $files['error'][$index] === UPLOAD_ERR_OK) {
            
            $uploadDir = 'images/' . $folder . '/';
            if (!file_exists($uploadDir)) {
                mkdir($uploadDir, 0777, true);
            }
            
            // Validate file type
            $allowedTypes = ['image/jpeg', 'image/jpg', 'image/png', 'image/gif', 'image/webp'];
            $fileType = mime_content_type($files['tmp_name'][$index]);
            
            if (!in_array($fileType, $allowedTypes)) {
                error_log("Invalid file type for index $index: $fileType");
                return $currentFile;
            }
            
            // Generate unique filename
            $fileName = time() . '_' . $index . '_' . preg_replace('/[^a-zA-Z0-9._-]/', '_', $files['name'][$index]);
            $targetFile = $uploadDir . $fileName;
            
            if (move_uploaded_file($files['tmp_name'][$index], $targetFile)) {
                // Add to media library
                $content = $this->getContent();
                if (!in_array($targetFile, $content['media']['images'])) {
                    $content['media']['images'][] = $targetFile;
                    $this->saveContent($content);
                }
                
                error_log("Successfully uploaded teacher image for index $index: $targetFile");
                return $targetFile;
            } else {
                error_log("Failed to move uploaded file for index $index: " . $files['tmp_name'][$index]);
            }
        } else {
            // Log why file wasn't processed
            if (!isset($files['tmp_name'][$index])) {
                error_log("No file uploaded for index $index, using current file: $currentFile");
            } elseif ($files['error'][$index] !== UPLOAD_ERR_OK) {
                error_log("Upload error for index $index: " . $files['error'][$index]);
            }
        }
        
        return $currentFile;
    }
    
    private function saveContent($content) {
        // Update stats
        $content['stats']['total_changes'] = ($content['stats']['total_changes'] ?? 0) + 1;
        
        // Ensure directory exists
        $dir = dirname($this->contentFile);
        if (!file_exists($dir)) {
            mkdir($dir, 0777, true);
        }
        
        file_put_contents($this->contentFile, json_encode($content, JSON_PRETTY_PRINT));
    }
    
    private function logActivity($page, $action) {
        $content = $this->getContent();
        
        $activity = [
            'page' => $page,
            'action' => $action,
            'date' => date('M j, g:i A')
        ];
        
        array_unshift($content['activity'], $activity);
        
        // Keep only last 50 activities
        $content['activity'] = array_slice($content['activity'], 0, 50);
        
        $this->saveContent($content);
    }
}
?>