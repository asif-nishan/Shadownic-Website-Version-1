<?php
namespace App\Http\Controllers;

use App\Models\Content;
use App\Models\SiteSetting;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AdminController extends Controller
{
    private array $types = [
        'service' => 'Services',
        'solution' => 'Solutions',
        'portfolio' => 'Portfolio',
        'blog' => 'Blog Posts',
    ];

    private array $pages = [
        'home' => [
            'label' => 'Homepage',
            'description' => 'Control the hero, service intro, statistics, value proposition, process, FAQ and call-to-action sections.',
            'groups' => [
                'Hero Section' => [
                    'home_eyebrow' => ['label'=>'Eyebrow','type'=>'text','default'=>'Business Automation Software'],
                    'hero_title' => ['label'=>'Hero Title','type'=>'text','default'=>'Software that helps your business run better.'],
                    'hero_text' => ['label'=>'Hero Description','type'=>'textarea','default'=>'Practical, scalable software solutions for retail, HR, service operations, e-commerce and growing organizations.'],
                    'home_hero_primary' => ['label'=>'Primary Button Text','type'=>'text','default'=>'Explore Solutions'],
                    'home_hero_secondary' => ['label'=>'Secondary Button Text','type'=>'text','default'=>'Request a Demo'],
                ],
                'Services Section' => [
                    'home_services_eyebrow' => ['label'=>'Eyebrow','type'=>'text','default'=>'What We Build'],
                    'home_services_title' => ['label'=>'Section Title','type'=>'text','default'=>'Software modules for every part of your operation'],
                    'home_services_text' => ['label'=>'Section Description','type'=>'textarea','default'=>'Choose a focused module or combine multiple systems into one connected business platform.'],
                ],
                'Statistics' => [
                    'home_stat_1_value'=>['label'=>'Statistic 1 Value','type'=>'text','default'=>'6+'],
                    'home_stat_1_label'=>['label'=>'Statistic 1 Label','type'=>'text','default'=>'Core Software Modules'],
                    'home_stat_2_value'=>['label'=>'Statistic 2 Value','type'=>'text','default'=>'Multi'],
                    'home_stat_2_label'=>['label'=>'Statistic 2 Label','type'=>'text','default'=>'Branch & Multi Device Ready'],
                    'home_stat_3_value'=>['label'=>'Statistic 3 Value','type'=>'text','default'=>'Cloud'],
                    'home_stat_3_label'=>['label'=>'Statistic 3 Label','type'=>'text','default'=>'& On-Premise Deployment'],
                    'home_stat_4_value'=>['label'=>'Statistic 4 Value','type'=>'text','default'=>'24/7'],
                    'home_stat_4_label'=>['label'=>'Statistic 4 Label','type'=>'text','default'=>'Technical Support'],
                ],
                'Why Choose Us' => [
                    'home_why_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Why Choose Shadownic Soft'],
                    'home_why_title'=>['label'=>'Section Title','type'=>'text','default'=>'Business-focused software development'],
                    'home_why_text'=>['label'=>'Section Description','type'=>'textarea','default'=>'We combine software engineering with a practical understanding of workflows, users, reporting and day-to-day operations.'],
                    'home_why_1_title'=>['label'=>'Card 1 Title','type'=>'text','default'=>'Customized Solutions'],
                    'home_why_1_text'=>['label'=>'Card 1 Description','type'=>'textarea','default'=>'Every business has unique requirements. We develop around your workflow and operational needs.'],
                    'home_why_2_title'=>['label'=>'Card 2 Title','type'=>'text','default'=>'Modern Technology'],
                    'home_why_2_text'=>['label'=>'Card 2 Description','type'=>'textarea','default'=>'Modern frameworks, responsive interfaces and secure development practices keep your platform maintainable.'],
                    'home_why_3_title'=>['label'=>'Card 3 Title','type'=>'text','default'=>'Dedicated Support'],
                    'home_why_3_text'=>['label'=>'Card 3 Description','type'=>'textarea','default'=>'We support users after launch with maintenance, troubleshooting and continuous improvements.'],
                    'home_why_4_title'=>['label'=>'Card 4 Title','type'=>'text','default'=>'Scalable Architecture'],
                    'home_why_4_text'=>['label'=>'Card 4 Description','type'=>'textarea','default'=>'Start with the modules you need and expand as your organization grows.'],
                ],
                'Process & FAQ' => [
                    'home_process_eyebrow'=>['label'=>'Process Eyebrow','type'=>'text','default'=>'How We Work'],
                    'home_process_title'=>['label'=>'Process Title','type'=>'text','default'=>'From business problem to dependable software'],
                    'home_process_text'=>['label'=>'Process Description','type'=>'textarea','default'=>'Requirements analysis, user-focused design, development, testing, deployment and ongoing support keep technology aligned with your organization.'],
                    'home_process_1_title'=>['label'=>'Step 1 Title','type'=>'text','default'=>'Discover the workflow'],
                    'home_process_1_text'=>['label'=>'Step 1 Description','type'=>'textarea','default'=>'We map your process, users, data and reporting needs before proposing a solution.'],
                    'home_process_2_title'=>['label'=>'Step 2 Title','type'=>'text','default'=>'Build with purpose'],
                    'home_process_2_text'=>['label'=>'Step 2 Description','type'=>'textarea','default'=>'We develop maintainable applications with clear permissions, reliable data structures and responsive interfaces.'],
                    'home_process_3_title'=>['label'=>'Step 3 Title','type'=>'text','default'=>'Improve continuously'],
                    'home_process_3_text'=>['label'=>'Step 3 Description','type'=>'textarea','default'=>'After launch, we help teams adopt the system, resolve issues and improve workflows.'],
                    'home_faq_1_q'=>['label'=>'FAQ 1 Question','type'=>'text','default'=>'Can you customize an existing workflow?'],
                    'home_faq_1_a'=>['label'=>'FAQ 1 Answer','type'=>'textarea','default'=>'Yes. We can adapt modules, permissions, reports and integrations around documented business requirements.'],
                    'home_faq_2_q'=>['label'=>'FAQ 2 Question','type'=>'text','default'=>'Do you support multi-branch operations?'],
                    'home_faq_2_a'=>['label'=>'FAQ 2 Answer','type'=>'textarea','default'=>'Yes. Systems can be designed for multiple outlets, users, devices and centralized reporting.'],
                    'home_faq_3_q'=>['label'=>'FAQ 3 Question','type'=>'text','default'=>'Can software run in the cloud?'],
                    'home_faq_3_a'=>['label'=>'FAQ 3 Answer','type'=>'textarea','default'=>'Yes. Deployment can be planned for cloud hosting or on-premise infrastructure.'],
                    'home_faq_4_q'=>['label'=>'FAQ 4 Question','type'=>'text','default'=>'Do you provide post-launch support?'],
                    'home_faq_4_a'=>['label'=>'FAQ 4 Answer','type'=>'textarea','default'=>'Yes. Maintenance, user support, troubleshooting and incremental improvements are available.'],
                ],
                'Final CTA' => [
                    'home_cta_title'=>['label'=>'CTA Title','type'=>'text','default'=>"Let's Build Your Digital Solution"],
                    'home_cta_text'=>['label'=>'CTA Description','type'=>'textarea','default'=>'Tell us about your business and we will help you choose the right technology.'],
                    'home_cta_button'=>['label'=>'CTA Button','type'=>'text','default'=>'Start a Conversation'],
                ],
            ],
        ],
        'about' => [
            'label'=>'About Us',
            'description'=>'Manage your company story, positioning, mission, vision and values.',
            'groups'=>[
                'Page Header'=>[
                    'about_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Your Trusted Technology Partner'],
                    'about_title'=>['label'=>'Page Title','type'=>'text','default'=>'Technology that understands how businesses work'],
                    'about_intro'=>['label'=>'Intro','type'=>'textarea','default'=>'Shadownic Soft builds practical business software that helps teams automate repetitive work, improve visibility and make better decisions.'],
                ],
                'Company Story'=>[
                    'about_story'=>['label'=>'Company Story','type'=>'textarea','default'=>'We combine software engineering with practical understanding of business workflows, reporting and day-to-day operations. Our focus is not simply to deliver software, but to build systems that people can actually use and businesses can depend on.'],
                    'about_expertise_title'=>['label'=>'Expertise Heading','type'=>'text','default'=>'Our expertise covers'],
                    'about_expertise'=>['label'=>'Expertise Items (one per line)','type'=>'textarea','default'=>"Business Management Software\nPOS & Inventory Systems\nAttendance Solutions\nQueue Management Systems\nParking Automation\nWeb Applications\nE-Commerce Platforms\nCustom Enterprise Software"],
                ],
                'Mission & Vision'=>[
                    'mission'=>['label'=>'Mission','type'=>'textarea','default'=>'Make business technology simpler, more useful and more accessible through reliable software and responsive support.'],
                    'vision'=>['label'=>'Vision','type'=>'textarea','default'=>'Become a trusted technology partner for organizations that want to modernize operations and grow with confidence.'],
                ],
                'Values'=>[
                    'about_value_1_title'=>['label'=>'Value 1','type'=>'text','default'=>'Business First'],
                    'about_value_1_text'=>['label'=>'Value 1 Description','type'=>'textarea','default'=>'We start with the workflow and business outcome, not the technology alone.'],
                    'about_value_2_title'=>['label'=>'Value 2','type'=>'text','default'=>'Reliable Delivery'],
                    'about_value_2_text'=>['label'=>'Value 2 Description','type'=>'textarea','default'=>'Clear requirements, testing and support help create dependable systems.'],
                    'about_value_3_title'=>['label'=>'Value 3','type'=>'text','default'=>'Long-Term Partnership'],
                    'about_value_3_text'=>['label'=>'Value 3 Description','type'=>'textarea','default'=>'We stay involved after launch so systems can improve as the business evolves.'],
                    'about_value_4_title'=>['label'=>'Value 4','type'=>'text','default'=>'Continuous Improvement'],
                    'about_value_4_text'=>['label'=>'Value 4 Description','type'=>'textarea','default'=>'We use feedback, data and operational experience to make products better.'],
                ],
                'Final CTA'=>[
                    'about_cta_title'=>['label'=>'CTA Title','type'=>'text','default'=>"Let's Build Your Digital Solution"],
                    'about_cta_text'=>['label'=>'CTA Text','type'=>'textarea','default'=>'Have a process that could work better? Let us understand it.'],
                ],
            ],
        ],
        'services' => [
            'label'=>'Services Page',
            'description'=>'Control the introduction and call-to-action on the services landing page. Individual services are managed in the Services module.',
            'groups'=>[
                'Page Header'=>[
                    'services_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Services'],
                    'services_title'=>['label'=>'Title','type'=>'text','default'=>'Software built around how your business runs'],
                    'services_intro'=>['label'=>'Description','type'=>'textarea','default'=>'Focused software modules for attendance, retail, customer flow, parking, e-commerce and custom business applications.'],
                ],
                'CTA'=>[
                    'services_cta_title'=>['label'=>'CTA Title','type'=>'text','default'=>'Not sure which module fits your business?'],
                    'services_cta_text'=>['label'=>'CTA Text','type'=>'textarea','default'=>'Tell us about your operation and we will recommend the right solution.'],
                    'services_cta_button'=>['label'=>'CTA Button','type'=>'text','default'=>'Request a Demo'],
                ],
            ],
        ],
        'solutions' => [
            'label'=>'Solutions Page',
            'description'=>'Control the solutions landing page. Individual solutions are managed in the Solutions module.',
            'groups'=>[
                'Page Header'=>[
                    'solutions_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Solutions'],
                    'solutions_title'=>['label'=>'Title','type'=>'text','default'=>'Purpose-built solutions for your industry'],
                    'solutions_intro'=>['label'=>'Description','type'=>'textarea','default'=>'We combine our core services into complete solutions for common business needs.'],
                ],
                'CTA'=>[
                    'solutions_cta_title'=>['label'=>'CTA Title','type'=>'text','default'=>"Let's Build Your Digital Solution"],
                    'solutions_cta_text'=>['label'=>'CTA Text','type'=>'textarea','default'=>'Need software for your business? Contact our team and discuss your workflow.'],
                ],
            ],
        ],
        'portfolio' => [
            'label'=>'Portfolio Page',
            'description'=>'Control the portfolio landing page. Individual projects are managed in the Portfolio module.',
            'groups'=>[
                'Page Header'=>[
                    'portfolio_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Portfolio'],
                    'portfolio_title'=>['label'=>'Title','type'=>'text','default'=>'Selected projects and business outcomes'],
                    'portfolio_intro'=>['label'=>'Description','type'=>'textarea','default'=>'Explore examples of software systems designed to solve real operational challenges across retail, logistics and online commerce.'],
                ],
                'CTA'=>[
                    'portfolio_cta_title'=>['label'=>'CTA Title','type'=>'text','default'=>'Have a similar project in mind?'],
                    'portfolio_cta_text'=>['label'=>'CTA Text','type'=>'textarea','default'=>'Share your requirements and we can discuss the right architecture, scope and delivery plan.'],
                ],
            ],
        ],
        'blog' => [
            'label'=>'Insights / Blog Page',
            'description'=>'Control the blog landing page. Individual articles are managed in the Blog Posts module.',
            'groups'=>[
                'Page Header'=>[
                    'blog_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Insights'],
                    'blog_title'=>['label'=>'Title','type'=>'text','default'=>'Practical insights for digital operations'],
                    'blog_intro'=>['label'=>'Description','type'=>'textarea','default'=>'Guides and perspectives on business automation, POS, inventory, attendance, e-commerce and technology decisions.'],
                ],
            ],
        ],
        'career' => [
            'label'=>'Career Page',
            'description'=>'Manage the recruitment message, candidate expectations and application call-to-action.',
            'groups'=>[
                'Page Header'=>[
                    'career_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Career'],
                    'career_title'=>['label'=>'Title','type'=>'text','default'=>'Build software that runs real businesses'],
                    'career_text'=>['label'=>'Intro','type'=>'textarea','default'=>'Join a team that works close to real business operations and builds software people depend on every day.'],
                ],
                'What We Look For'=>[
                    'career_look_1'=>['label'=>'Requirement 1','type'=>'text','default'=>'Solid fundamentals in PHP / Laravel or JavaScript / Vue.js'],
                    'career_look_2'=>['label'=>'Requirement 2','type'=>'text','default'=>'Comfort working directly with business requirements, not just tickets'],
                    'career_look_3'=>['label'=>'Requirement 3','type'=>'text','default'=>'Attention to detail in reporting-heavy, data-accurate systems'],
                    'career_look_4'=>['label'=>'Requirement 4','type'=>'text','default'=>'Willingness to support what you ship'],
                ],
                'What You Get'=>[
                    'career_get_1'=>['label'=>'Benefit 1','type'=>'text','default'=>'Ownership over real product modules'],
                    'career_get_2'=>['label'=>'Benefit 2','type'=>'text','default'=>'Direct exposure to client operations across multiple industries'],
                    'career_get_3'=>['label'=>'Benefit 3','type'=>'text','default'=>'A team that ships, supports and improves software'],
                ],
                'CTA'=>[
                    'career_cta_title'=>['label'=>'CTA Title','type'=>'text','default'=>"Don't see an open role that fits?"],
                    'career_cta_text'=>['label'=>'CTA Text','type'=>'textarea','default'=>'Send your CV and a short note about what you would like to work on.'],
                ],
            ],
        ],
        'contact' => [
            'label'=>'Contact Page',
            'description'=>'Manage contact page messaging and conversion prompts. Phone, email and address are managed in Global Settings.',
            'groups'=>[
                'Page Header'=>[
                    'contact_eyebrow'=>['label'=>'Eyebrow','type'=>'text','default'=>'Contact'],
                    'contact_title'=>['label'=>'Title','type'=>'text','default'=>"Let's Build Your Digital Solution"],
                    'contact_intro'=>['label'=>'Intro','type'=>'textarea','default'=>'Tell us about your workflow, current challenges and what you want to improve. We will help you define the next step.'],
                ],
                'Form'=>[
                    'contact_form_title'=>['label'=>'Form Heading','type'=>'text','default'=>'Start a conversation'],
                    'contact_form_note'=>['label'=>'Form Note','type'=>'textarea','default'=>'Share a few details and our team can follow up with you.'],
                    'contact_submit_text'=>['label'=>'Submit Button','type'=>'text','default'=>'Send Message'],
                ],
                'Sidebar'=>[
                    'contact_phone_title'=>['label'=>'Phone Card Title','type'=>'text','default'=>'Call our team'],
                    'contact_email_title'=>['label'=>'Email Card Title','type'=>'text','default'=>'Send an email'],
                    'contact_address_title'=>['label'=>'Address Card Title','type'=>'text','default'=>'Visit our office'],
                ],
            ],
        ],
        'legal' => [
            'label'=>'Legal Pages',
            'description'=>'Manage Privacy Policy and Terms & Conditions from one dedicated module.',
            'groups'=>[
                'Privacy Policy'=>[
                    'privacy_title'=>['label'=>'Privacy Policy Title','type'=>'text','default'=>'Privacy Policy'],
                    'privacy_policy'=>['label'=>'Privacy Policy Content','type'=>'textarea','default'=>'Explain what information the website collects, why it is collected, how it is used, retention, cookies, third-party services and contact details for privacy questions.'],
                ],
                'Terms & Conditions'=>[
                    'terms_title'=>['label'=>'Terms & Conditions Title','type'=>'text','default'=>'Terms & Conditions'],
                    'terms_conditions'=>['label'=>'Terms & Conditions Content','type'=>'textarea','default'=>'Define acceptable use, intellectual property, service information, limitations, external links, changes to terms and contact information.'],
                ],
            ],
        ],
        'chat' => [
            'label'=>'Live Chat',
            'description'=>'Configure floating WhatsApp and Messenger contact buttons shown across the website.',
            'groups'=>[
                'Chat Widget'=>[
                    'chat_enabled'=>['label'=>'Enable Live Chat','type'=>'checkbox','default'=>'1'],
                    'chat_whatsapp'=>['label'=>'WhatsApp Number','type'=>'text','default'=>''],
                    'chat_whatsapp_message'=>['label'=>'WhatsApp Pre-filled Message','type'=>'textarea','default'=>'Hello Shadownic Soft, I would like to know more about your software solutions.'],
                    'chat_messenger'=>['label'=>'Messenger Page Username / ID','type'=>'text','default'=>''],
                    'chat_label'=>['label'=>'Widget Greeting','type'=>'text','default'=>'Chat with our team'],
                ],
            ],
        ],
        'global' => [
            'label'=>'Global Settings',
            'description'=>'Branding, contact details, navigation, social profiles, SEO and site-wide scripts.',
            'groups'=>[
                'Brand & Contact'=>[
                    'site_name'=>['label'=>'Website Name','type'=>'text','default'=>'Shadownic Soft'],
                    'site_tagline'=>['label'=>'Tagline','type'=>'text','default'=>'Our Effort, Your Business.'],
                    'contact_phone'=>['label'=>'Phone','type'=>'text','default'=>'+880-1XXXXXXXXX'],
                    'contact_email'=>['label'=>'Email','type'=>'email','default'=>'info@shadownicsoft.com'],
                    'contact_address'=>['label'=>'Address','type'=>'textarea','default'=>'Dhaka, Bangladesh'],
                    'logo'=>['label'=>'Header / Main Logo','type'=>'file','default'=>null],
                    'footer_logo'=>['label'=>'Footer Logo','type'=>'file','default'=>null],
                    'favicon'=>['label'=>'Favicon','type'=>'file','default'=>null],
                    'footer_text'=>['label'=>'Footer Description','type'=>'textarea','default'=>'Business software and automation solutions designed around real workflows.'],
                ],
                'Social Profiles'=>[
                    'social_facebook'=>['label'=>'Facebook URL','type'=>'url','default'=>''],
                    'social_linkedin'=>['label'=>'LinkedIn URL','type'=>'url','default'=>''],
                    'social_youtube'=>['label'=>'YouTube URL','type'=>'url','default'=>''],
                ],
                'SEO'=>[
                    'meta_description'=>['label'=>'Default Meta Description','type'=>'textarea','default'=>'Shadownic Soft builds business software and automation solutions for retail, HR, service operations, e-commerce and growing organizations.'],
                ],
                'Analytics & Advertising'=>[
                    'adsense_code'=>['label'=>'Google AdSense Code','type'=>'textarea','default'=>''],
                ],
            ],
        ],
    ];

    public function dashboard(): View {
        $this->guard();
        return view('admin.dashboard', [
            'counts'=>collect($this->types)->mapWithKeys(fn($v,$k)=>[$k=>Content::where('type',$k)->count()]),
            'pageCount'=>count($this->pages)-2,
        ]);
    }

    public function page(string $page): View {
        $this->guard();
        abort_unless(isset($this->pages[$page]),404);
        return view('admin.pages.form', [
            'page'=>$page,
            'module'=>$this->pages[$page],
            'values'=>$this->pageValues($page),
        ]);
    }

    public function savePage(Request $r,string $page): RedirectResponse {
        $this->guard();
        abort_unless(isset($this->pages[$page]),404);
        $fields=[];
        foreach($this->pages[$page]['groups'] as $group=>$groupFields){
            foreach($groupFields as $key=>$definition){
                $rules = match($definition['type']){
                    'email'=>'nullable|email|max:255',
                    'url'=>'nullable|url|max:500',
                    'checkbox'=>'nullable|boolean',
                    'file'=>'nullable|image|max:4096',
                    default=>'nullable|string|max:30000',
                };
                $fields[$key]=$rules;
            }
        }
        $data=$r->validate($fields);
        foreach($fields as $key=>$rule){
            if (($this->fieldType($page,$key)) === 'file') {
                if ($r->hasFile($key)) {
                    SiteSetting::set($key, $this->upload($r,$key,'branding'));
                }
                continue;
            }
            SiteSetting::set($key, $key === 'chat_enabled' ? ($r->boolean($key) ? '1' : '0') : ($data[$key] ?? ''));
        }
        return back()->with('success',$this->pages[$page]['label'].' updated successfully.');
    }

    public function settings(): View { $this->guard(); return redirect()->route('admin.pages','global'); }
    public function saveSettings(Request $r): RedirectResponse { $this->guard(); return $this->savePage($r,'global'); }

    public function contents(string $type): View {
        $this->guard(); abort_unless(isset($this->types[$type]),404);
        return view('admin.contents.index',['type'=>$type,'label'=>$this->types[$type],'items'=>Content::where('type',$type)->orderBy('sort_order')->orderBy('id')->get()]);
    }
    public function create(string $type): View {
        $this->guard(); abort_unless(isset($this->types[$type]),404);
        return view('admin.contents.form',['type'=>$type,'label'=>$this->types[$type],'item'=>new Content(['is_published'=>true]),'data'=>[]]);
    }
    public function store(Request $r,string $type): RedirectResponse { $this->guard(); return $this->save($r,$type,new Content()); }
    public function edit(string $type,Content $content): View {
        $this->guard(); abort_unless($content->type===$type,404);
        return view('admin.contents.form',['type'=>$type,'label'=>$this->types[$type],'item'=>$content,'data'=>$content->data??[]]);
    }
    public function update(Request $r,string $type,Content $content): RedirectResponse { $this->guard(); abort_unless($content->type===$type,404); return $this->save($r,$type,$content); }
    public function destroy(string $type,Content $content): RedirectResponse { $this->guard(); abort_unless($content->type===$type,404); $content->delete(); return back()->with('success','Content deleted.'); }

    private function save(Request $r,string $type,Content $item): RedirectResponse {
        $v=$r->validate(['title'=>'required|string|max:255','slug'=>'nullable|string|max:255','excerpt'=>'nullable|string|max:1000','body'=>'nullable|string','data'=>'nullable|string','is_published'=>'nullable','sort_order'=>'nullable|integer|min:0','image'=>'nullable|image|max:4096']);
        $item->type=$type; $item->title=$v['title']; $item->slug=Str::slug($v['slug']?:$v['title']); $item->excerpt=$v['excerpt']??null; $item->body=$v['body']??null; $item->data=$this->parseData($v['data']??''); $item->is_published=$r->boolean('is_published'); $item->sort_order=(int)($v['sort_order']??0);
        if($r->hasFile('image')) $item->image=$this->upload($r,'image',$type);
        $item->save();
        return redirect()->route('admin.contents.index',$type)->with('success','Content saved successfully.');
    }
    private function parseData(string $raw): array {
        $out=[];
        foreach(preg_split('/\R/',$raw) as $line){
            $line=trim($line); if($line==='') continue;
            [$k,$v]=array_pad(explode('|',$line,2),2,''); $key=trim($k); $value=trim($v);
            if($key==='') continue;
            $out[$key]=$key==='case_study_route' ? $value : array_values(array_filter(array_map('trim',explode(',',$value))));
        }
        return $out;
    }
    private function upload(Request $r,string $field,string $folder): string {
        $file=$r->file($field); $dir=public_path('uploads/'.$folder);
        if(!is_dir($dir)) mkdir($dir,0755,true);
        $name=Str::uuid().'.'.$file->getClientOriginalExtension(); $file->move($dir,$name);
        return 'uploads/'.$folder.'/'.$name;
    }
    private function pageValues(string $page): array {
        $values=[];
        foreach($this->pages[$page]['groups'] as $fields){
            foreach($fields as $key=>$definition) $values[$key]=SiteSetting::get($key,$definition['default']);
        }
        return $values;
    }

    private function fieldType(string $page,string $key): string {
        foreach($this->pages[$page]['groups'] as $groupFields){
            if(isset($groupFields[$key])) return $groupFields[$key]['type'];
        }
        return 'text';
    }

    private function guard(): void { abort_unless(auth()->user()?->is_admin,403); }
}
