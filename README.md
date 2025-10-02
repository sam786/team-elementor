# Team Elementor Plugin

Team Elementor allows you to manage team members with a Custom Post Type (CPT) and display them on the frontend using an Elementor widget. Includes HR role management, skill taxonomy, search, and AJAX filtering.

---

## Installation

1. Upload the `team-elementor` folder to `/wp-content/plugins/`.
2. Activate the plugin through the WordPress admin.
3. Go to **Team Members -> Add New** to create team members.
4. Use the **Team Members Grid** Elementor widget to display members.

---

## Usage

- **Parent Container Settings:** (Container Layout = Flexbox) and (Content Width = Full Width).
- **Title & Description:** Set a custom widget title and description.  
- **Layout:** Choose grid or list layout.  
- **Image Shape:** Choose circle or box style.
- **Search:** Enable search bar to filter by name.  
- **Filters:** Filter by role or skills.  
- **Pagination:** Load more button for large teams.  
- **Dark Mode:** Toggle widget styling. 

---

## Design Choices

### CPT vs Custom Table
- **CPT:** Simpler integration with WordPress, works seamlessly with REST API, Elementor, and capabilities.

### API Structure
- **REST Endpoint:** `/wp-json/team/v1/members`  
- **Query Params:** `role`, `skills`, `search`, `per_page`, `page`  
- **Response:** Returns member ID, name, role, email, skills, and profile picture.  

---

## Known Limitations / Improvements

- Currently loads only `thumbnail` size for profile pictures. Consider full-size or lazy-loading images.  
- HR role has broad permissions; future: more granular control.  
- Large datasets may require caching improvements (currently using 10-minute transient).  
- Skills AJAX search limited to 10 terms per query.  
- Widget does not support custom templates for list/grid styling.  

---

## Screenshots / Demo

1. Team Members CPT Admin Page  
2. Member Details Meta Box  
3. Elementor Widget Options  
4. Frontend Team Grid  

---

## Changelog

### 1.0.0
- Initial release.
