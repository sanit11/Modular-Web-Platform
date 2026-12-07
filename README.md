# Modular-Web-Platform
Modular Web Platform for Commercial Presentation and Online Bidding (18 files)

Main Technologies Used: HTML5, CSS3, PHP (Server-Side), Native SMTP Protocol (Socket fsockopen)
Source Package Structure: 18 source files (14 HTML5 pages, 1 CSS3 stylesheet, 1 PHP script, 2 SEO files)

1. Purpose and purpose of the application
The application is a web platform for commercial presentation, structured cataloging of services and automated receipt of requests for quotations, designed as a modular template (multi-page architecture). The solution is intended for companies in the field of construction, renovation, installations and related services, offering a complete flow of information, navigation and contact.
2. System architecture
The application is built on a classic Client-Server architecture, without dependencies on external content management systems (third-party CMSs) or vulnerable external libraries, ensuring maximum loading speed, increased security and full control over the source code:
• Presentation level (Front-End): Modularly structured in 14 interconnected static pages (home page, 8 pages dedicated to service and recruitment departments, 3 legal compliance/GDPR pages, transactional confirmation page and contact page), controlled unitarily through a centralized style sheet (style.css).
• Processing level (Back-End): Built on a dedicated server-side script (send.php) that manages the validation, sanitization and secure transmission of data entered by users in the bidding form.
• SEO indexing and structuring level: Includes dedicated files for search engines (robots.txt and sitemap.xml), optimized for web crawlers and the semantic hierarchy of the 14 pages of the platform.
