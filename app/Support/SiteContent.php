<?php
namespace App\Support;

use App\Models\Content;
use App\Models\SiteSetting;

class SiteContent
{
    public static function setting(string $key, $default = null) {
        return SiteSetting::get($key, $default);
    }

    public static function services(): array {
        return self::records('service', self::fallbackServices());
    }
    public static function solutions(): array {
        return self::records('solution', self::fallbackSolutions());
    }
    public static function portfolio(): array {
        return self::records('portfolio', self::fallbackPortfolio(), false);
    }
    public static function blogPosts(): array {
        return self::records('blog', self::fallbackBlogs(), true);
    }

    private static function records(string $type, array $fallback, bool $keyed=true): array {
        $rows = Content::where('type',$type)->published()->orderBy('sort_order')->orderBy('id')->get();
        $fallback = $keyed ? $fallback : array_reduce($fallback, function($carry,$item){
            $carry[$item['slug']] = $item; return $carry;
        }, []);
        if ($rows->isEmpty()) {
            return $keyed ? $fallback : array_values(array_map(
                fn($item,$slug) => array_merge(['slug'=>$slug],$item),
                $fallback, array_keys($fallback)
            ));
        }

        $out=[];
        foreach($rows as $row){
            $base = $fallback[$row->slug] ?? [];
            $item=[
                'title'=>$row->title ?: ($base['title'] ?? ''),
                'tagline'=>$row->excerpt ?: ($base['tagline'] ?? ''),
                'description'=>$row->excerpt ?: ($base['description'] ?? $base['tagline'] ?? ''),
                'intro'=>$row->body ?: ($base['intro'] ?? ''),
                'excerpt'=>$row->excerpt ?: ($base['excerpt'] ?? ''),
                'image'=>$row->image ?: ($base['image'] ?? null),
                'data'=>$row->data ?? [],
                'body'=>$row->body ?: ($base['body'] ?? ''),
            ];
            $item = array_merge($base,$item);
            if (is_array($row->data)) $item=array_merge($item,$row->data);

            if ($type === 'portfolio' && empty($item['case_study_route'])) {
                $item['case_study_route'] = match ($row->slug) {
                    'retail-pos-inventory-system' => 'case-study.retail-pos',
                    'courier-management-system' => 'case-study.courier-management',
                    'ecommerce-platform' => 'case-study.ecommerce-platform',
                    default => null,
                };
            }
            if ($keyed) $out[$row->slug]=$item;
            else $out[] = array_merge(['slug'=>$row->slug],$item);
        }
        return $out;
    }

    public static function fallbackServices(): array {
        return [
            'attendance-management-system'=>[
                'title'=>'Attendance Management System',
                'tagline'=>'Workforce visibility, attendance accuracy and smarter HR operations.',
                'intro'=>'A professional workforce attendance platform designed to replace manual registers and disconnected attendance processes with centralized, real-time workforce visibility. Track employee attendance, shifts, leave, departments and reports from one secure system.',
                'overview'=>'Designed for organizations that need reliable attendance data across departments, branches and biometric devices. The platform centralizes attendance events and turns them into actionable HR reports.',
                'features'=>['Employee & Department Management','Fingerprint / Biometric Device Integration','Real-time Attendance Tracking','Shift & Roster Management','Late, Early Exit & Absence Monitoring','Leave & Holiday Management','Monthly Attendance & HR Reports','Multi-Branch & Multi-Device Support'],
                'benefits'=>['Reduce manual attendance errors and disputes','Save HR time through automated calculations and reports','Improve workforce visibility across locations','Create consistent attendance policies and records','Support payroll preparation with reliable attendance data'],
                'modules'=>['Employee Directory','Attendance Dashboard','Biometric Device Management','Shift & Roster','Leave Management','Holiday Calendar','Reports & Analytics','User Roles & Permissions'],
                'integrations'=>['Fingerprint / Biometric Devices','Payroll or HR Software','Email Notifications','Excel / CSV Reporting'],
                'suitable_for'=>['Corporate Offices','Retail & Super Shops','Factories','Educational Institutions','Healthcare Organizations','Multi-Branch Businesses'],
                'process'=>['Understand workforce rules and attendance policies','Configure departments, shifts, devices and user permissions','Integrate biometric devices and validate attendance data','Train HR and management users','Deploy, monitor and continuously improve the system']
            ],
            'inventory-pos-software'=>[
                'title'=>'Inventory & POS Management System',
                'tagline'=>'A connected retail platform for billing, inventory, purchasing and business control.',
                'intro'=>'A complete POS and inventory management solution that connects sales, purchasing, stock, products, customers, suppliers and reporting in one operational platform. Built for businesses that need faster billing and dependable inventory visibility.',
                'overview'=>'From a single outlet to a multi-branch retail operation, the system gives management a centralized view of stock movement, sales performance, purchasing and profitability while giving frontline teams a fast, practical POS experience.',
                'features'=>['Fast POS Billing & Invoice Management','Product, Category, Brand & Variant Management','Barcode / SKU Management','Purchase & Goods Receiving','Sales, Returns & Refunds','Real-time Stock & Stock Transfer','Supplier & Customer Management','Multi-Branch Operations','Cashier & User Permissions','Sales, Stock & Profitability Reports'],
                'benefits'=>['Reduce billing and stock-entry errors','Know current stock before making purchasing decisions','Improve branch-level operational control','Track sales, returns, purchases and stock movement','Give management clear reports for faster decisions'],
                'modules'=>['POS Counter','Product Catalog','Purchase Management','Inventory Control','Stock Transfer','Customer Management','Supplier Management','Reports & Analytics','User & Role Management'],
                'integrations'=>['Barcode Scanners','Receipt Printers','Cash Drawers','Payment Gateways / MFS','Accounting or ERP APIs'],
                'suitable_for'=>['Super Shops','Retail Stores','Pharmacies','Restaurants','Distributors','Wholesale Businesses','Multi-Branch Retailers'],
                'process'=>['Map products, sales, purchase and inventory workflows','Configure branches, users, taxes, pricing and permissions','Import master data and validate opening stock','Configure POS hardware and integrations','Train users and launch with operational support']
            ],
            'queue-management-system'=>[
                'title'=>'Queue Management System',
                'tagline'=>'Turn waiting lines into an organized, measurable customer service experience.',
                'intro'=>'A digital queue and token management platform that organizes customer flow, reduces uncertainty and helps service teams serve customers more efficiently. Manage tokens, counters, service categories and real-time displays from a centralized dashboard.',
                'overview'=>'The system is designed for high-footfall environments where customer experience depends on clear queue discipline, efficient counter allocation and visibility into service performance.',
                'features'=>['Digital Token Generation','Service & Counter Management','Customer Calling / Recall','TV or LED Token Display','Voice Announcement Support','Priority Queue Handling','Real-time Queue Monitoring','Counter Performance Reports'],
                'benefits'=>['Reduce crowding and unmanaged waiting lines','Give customers clear information about their turn','Balance workloads across service counters','Measure service volume and counter performance','Improve the overall customer experience'],
                'modules'=>['Token Desk / Kiosk','Counter Dashboard','Display Controller','Service Configuration','Queue Monitor','Reports & Analytics','Admin & User Management'],
                'integrations'=>['TV / LED Displays','Thermal Printers','Voice Announcement Systems','Web-based Dashboards'],
                'suitable_for'=>['Hospitals & Clinics','Banks & Financial Institutions','Government Offices','Customer Service Centers','Diagnostic Centers','Utility Service Offices'],
                'process'=>['Analyze customer flow and service categories','Design token and counter rules','Configure displays, calling and priority logic','Pilot the system with service teams','Deploy and monitor queue performance']
            ],
            'parking-management-system'=>[
                'title'=>'Parking Management System',
                'tagline'=>'Automate vehicle entry, parking operations, payment control and reporting.',
                'intro'=>'A smart parking management platform for organizations that need accurate vehicle movement records, controlled access and transparent parking operations. Manage entries, exits, tickets, passes, payments and parking reports from one system.',
                'overview'=>'Suitable for shopping centers, offices, hospitals and managed parking facilities where operators need better control over vehicle flow, parking duration, customer rules and revenue visibility.',
                'features'=>['Vehicle Entry & Exit Management','Ticket / Slip Generation','Parking Slot & Zone Management','Monthly / Contract Parking Passes','Customer & Vehicle Records','Parking Fee Calculation','Payment & Collection Tracking','Daily, Monthly & Revenue Reports','CCTV / Camera Integration'],
                'benefits'=>['Reduce manual parking records','Improve entry and exit control','Calculate parking charges consistently','Track parking utilization and revenue','Create auditable vehicle and payment records'],
                'modules'=>['Entry Management','Exit Management','Parking Rules','Pass Management','Payment Management','Vehicle Database','Reports & Dashboard','Operator & User Permissions'],
                'integrations'=>['Barrier Gates','Ticket Printers','CCTV / IP Cameras','ANPR / License Plate Cameras','Payment Systems'],
                'suitable_for'=>['Shopping Malls','Corporate Offices','Hospitals','Hotels','Residential Complexes','Commercial Parking Facilities'],
                'process'=>['Survey parking layout, rules and customer categories','Configure entry, exit and pricing policies','Integrate gates, printers and cameras where required','Test operational scenarios and exception cases','Train operators and launch with support']
            ],
            'e-commerce-solution'=>[
                'title'=>'E-Commerce Solution',
                'tagline'=>'A conversion-focused digital storefront connected to your business operations.',
                'intro'=>'Modern e-commerce platforms that help businesses showcase products, accept online orders, manage customers and connect digital sales with inventory and fulfillment workflows.',
                'overview'=>'We build e-commerce experiences around your catalog, customer journey and operational processes—from product discovery and checkout to order management, delivery coordination and business reporting.',
                'features'=>['Responsive Product Catalog','Category, Brand & Product Management','Search, Filters & Product Discovery','Shopping Cart & Checkout','Online Payment Integration','Order & Customer Management','Coupon / Promotion Management','Delivery & Fulfillment Workflow','SEO-friendly Content Structure','Sales & Order Reporting'],
                'benefits'=>['Create a professional online sales channel','Make product discovery faster and easier','Centralize orders and customer information','Reduce manual order processing','Build a scalable foundation for digital growth'],
                'modules'=>['Storefront','Product Management','Cart & Checkout','Order Management','Customer Accounts','Promotions','Payment Management','Delivery Management','Reports'],
                'integrations'=>['bKash / Nagad / Card Payments','Courier & Delivery APIs','SMS / Email Notifications','Inventory / ERP APIs','Analytics & Marketing Tools'],
                'suitable_for'=>['Retail Brands','Beauty & Lifestyle Businesses','Manufacturers','Distributors','D2C Brands','Growing Online Stores'],
                'process'=>['Plan catalog, customer journey and operational workflow','Design storefront and checkout experience','Develop catalog, ordering and management modules','Integrate payments, delivery and business systems','Test, launch, optimize and provide ongoing support']
            ],
            'custom-software-development'=>[
                'title'=>'Custom Software Development',
                'tagline'=>'Purpose-built business applications engineered around your exact workflow.',
                'intro'=>'We design and develop custom web applications, internal business platforms, automation tools and enterprise systems around the way your organization actually operates—not around a generic software template.',
                'overview'=>'From a focused workflow application to a multi-module business platform, we translate business requirements into secure, maintainable and scalable software with clear roles, reporting, integrations and room for future expansion.',
                'features'=>['Business Process Automation','Custom Web Application Development','Role & Permission Management','Workflow & Approval Systems','REST API Development & Integration','Dashboard & Business Reporting','Third-Party System Integration','Cloud & On-Premise Deployment','Data Migration & System Modernization','Maintenance & Continuous Improvement'],
                'benefits'=>['Eliminate repetitive manual processes','Centralize operational data and reporting','Build software around your unique business rules','Integrate existing systems instead of replacing everything','Create a scalable technology foundation for future growth'],
                'modules'=>['Requirement Analysis','UI/UX & Product Design','Application Development','API & Integration Layer','Reporting & Analytics','Security & Access Control','Deployment & DevOps','Support & Maintenance'],
                'integrations'=>['ERP / Accounting Systems','Payment & MFS APIs','SMS / Email Services','Biometric & IoT Devices','Third-Party REST APIs'],
                'suitable_for'=>['SMEs','Growing Enterprises','Corporate Teams','Retail Groups','Service Organizations','Organizations Replacing Legacy Software'],
                'process'=>['Discovery workshop and requirements analysis','Solution architecture, UX and technical planning','Agile development with review milestones','Quality assurance, security and user acceptance testing','Deployment, training, documentation and ongoing support']
            ],
        ];
    }
    public static function fallbackSolutions(): array {
        return [
            'retail-business-solution'=>['title'=>'Retail Business Solution','description'=>'End-to-end technology for retail businesses covering POS, inventory, purchasing, sales, customers and multi-branch reporting.'],
            'enterprise-automation'=>['title'=>'Enterprise Automation','description'=>'Custom automation software that streamlines internal workflows, approvals and reporting for growing organizations.'],
            'hr-management-solution'=>['title'=>'HR Management Solution','description'=>'Attendance, shift, leave, payroll and employee management tools that give HR teams real-time workforce visibility.'],
            'cloud-software-solution'=>['title'=>'Cloud Software Solution','description'=>'Secure, scalable cloud-hosted applications that let teams access business systems from anywhere.'],
        ];
    }
    public static function fallbackPortfolio(): array {
        return [
            ['slug'=>'retail-pos-inventory-system','title'=>'Retail POS & Inventory System','industry'=>'Retail Business','solution'=>'Centralized POS, inventory, purchasing, sales and reporting system.','results'=>['Faster billing','Accurate stock management','Better business reporting'],'case_study_route'=>'case-study.retail-pos'],
            ['slug'=>'courier-management-system','title'=>'Courier Management System','industry'=>'Logistics','solution'=>'Digital courier booking, tracking and reporting platform.','results'=>['Customer Management','Parcel Tracking','Delivery Reports'],'case_study_route'=>'case-study.courier-management'],
            ['slug'=>'ecommerce-platform','title'=>'E-Commerce Platform','industry'=>'Online Retail','solution'=>'Online shopping platform with product management, ordering and payment integration.','results'=>['Product Management','Order Management','Payment Integration'],'case_study_route'=>'case-study.ecommerce-platform'],
        ];
    }
    public static function fallbackBlogs(): array {
        $items=[
            ['what-is-pos-software-and-why-retail-businesses-need-it','What is POS Software and Why Retail Businesses Need It?','How point-of-sale software helps retail businesses simplify billing, manage stock and understand daily sales performance.'],
            ['benefits-of-inventory-management-software','Benefits of Inventory Management Software','How automated inventory tracking reduces stockouts, prevents overordering and gives businesses a clear view of stock movement.'],
            ['how-digital-attendance-systems-improve-productivity','How Digital Attendance Systems Improve Productivity','Why digital attendance tracking saves time, reduces disputes and improves workforce reporting.'],
            ['manual-vs-automated-business-management','Manual vs Automated Business Management','A practical comparison of spreadsheet-driven operations and automated business management software.'],
            ['how-queue-management-improves-customer-experience','How Queue Management Improves Customer Experience','How digital token systems and real-time displays improve service flow and customer experience.'],
            ['importance-of-business-automation-software','Importance of Business Automation Software','Why automating repetitive processes can improve accuracy, visibility and operational efficiency.'],
            ['how-e-commerce-helps-small-businesses-grow','How E-Commerce Helps Small Businesses Grow','How selling online can open new markets and support scalable order management.'],
            ['laravel-development-benefits-for-enterprise-software','Laravel Development Benefits for Enterprise Software','Why Laravel is a strong choice for secure, maintainable enterprise-grade business applications.'],
            ['cloud-software-vs-desktop-software','Cloud Software vs Desktop Software','A practical guide to choosing cloud-hosted or desktop business software.'],
            ['future-of-business-automation-in-bangladesh','Future of Business Automation in Bangladesh','How digital transformation and business automation are changing operations across Bangladesh.'],
        ];
        $out=[]; foreach($items as $x) $out[$x[0]]=['title'=>$x[1],'excerpt'=>$x[2],'body'=>$x[2].' Businesses increasingly need reliable systems that turn operational data into useful decisions. A thoughtful implementation begins with workflow analysis, clear requirements, user training and measurable outcomes.'];
        return $out;
    }
}