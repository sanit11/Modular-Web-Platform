```
# Modular-Web-Platform
```

```
Modular Web Platform for Commercial Presentation and Online Bidding (18 files)
```

```
Main Technologies Used: HTML5, CSS3, PHP (Server-Side), Native SMTP Protocol
(Socket fsockopen)
Source Package Structure: 18 source files (14 HTML5 pages, 1 CSS3 stylesheet, 1
PHP script, 2 SEO files)
```

# `1. Purpose and purpose of the application` 

```
The application is a web platform for commercial presentation, structured
cataloging of services and automated receipt of requests for quotations,
designed as a modular template (multi-page architecture). The solution is
intended for companies in the field of construction, renovation, installations
and related services, offering a complete flow of information, navigation and
contact.
```

# `2. System architecture.` 

```
The application is built on a classic Client-Server architecture, without
dependencies on external content management systems (third-party CMSs) or
vulnerable external libraries, ensuring maximum loading speed, increased
security and full control over the source code:
```

```
. Presentation level (Front-End): Modularly structured in 14 interconnected
static pages (home page, 8 pages dedicated to service and recruitment
departments, 3 legal compliance/GDPR pages, transactional confirmation page and
contact page), controlled unitarily through a centralized style sheet
(style.css).
```

```
• Processing level (Back-End): Built on a dedicated server-side script
(send.php) that manages the validation, sanitization and secure transmission of
data entered by users in the bidding form.
```

```
• SEO indexing and structuring level: Includes dedicated files for search
engines (robots.txt and sitemap.xml), optimized for web crawlers and the
semantic hierarchy of the 14 pages of the platform.
```

# `4. Technologies and standards implemented` 

```
• HTML5 (HyperText Markup Language):  Used for semantic structuring of content,
integration of multimedia elements, interactive forms with native validation and
external geolocation components for 2D and 3D/Satellite cartographic
visualization.
```

```
• CSS3 (Cascading Style Sheets): Implemented in a single file (style.css) using
modern layout techniques (CSS Grid and Flexbox), fully Responsive design
(adaptable on desktop, tablet and mobile through @media rules), fluid visual
transitions, on-page search highlighting system and fixed UI components
(floating quick navigation button and modular cookie consent banner).
```

```
• PHP (Hypertext Preprocessor): Used on the server side for processing HTTP POST
requests, strict filtering of input data (protection against XSS and Email
Header Injection attacks via strip_tags, htmlspecialchars and email format
validation filters), as well as mandatory GDPR consent verification.
```

```
• Native SMTP protocol via Sockets (fsockopen): The application integrates its
own function for direct communication with the mail server via PHP sockets,
without third-party libraries. It supports SSL (port 465) and TLS/STARTTLS (port
587) encrypted connections, Base64-encoded AUTH LOGIN authentication, UTF-8
encoding of headers and validation according to the SMTP RFC standard.
```

# `5. Main developed functionalities` 

- `Internal search engine: Fast search in the page content with visual highlighting of results.` 

```
• GDPR & Cookies Compliance: Modular cookie preference management system and
dedicated legal pages.
```

- `Interactive geolocation: Dual interactive map display mode (2D street view and satellite/3D view).` 

```
• Transactional bidding flow: Contact form with double validation (client +
server), authenticated SMTP transmission and confirmation page.
```

`6. Inventory of the 18 component files of the project The source package contains 18 original, anonymized files:` 

```
• HTML5 pages (14 files): index.html, despre-noi.html, servicii.html,
constructii.html, renovari.html, instalatii.html, finisaje.html, amenajari.html,
consultenta.html, cariere.html, contact.html, politica-confidentialitate.html,
politica-cookies.html, termeni-conditii.html / confirmare.html.
```

```
• CSS3 Stylesheet (1 file): style.css (full visual architecture and responsive
rules).
```

- `PHP Back-End Script (1 file): send.php (form processing, security and native SMTP client).` 

- `SEO configuration files (2 files): robots.txt and sitemap.xml.` 

