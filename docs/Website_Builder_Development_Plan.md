# Website Builder System – Development Plan

## 🎯 PROJECT GOAL (Phase 1 – MVP)
Build a Laravel-based website builder where:
- Admin creates themes and websites.
- Users manage content on predefined theme pages.
- Each website runs on its own subdomain.
- Pages support banners, content blocks, forms, and SEO.
- Websites can expire or run indefinitely.

---

## 🏗 PHASE 1: SYSTEM FOUNDATION

### 1. Project Setup
- Create Laravel project.
- Configure environment, mail, storage, queues.
- Setup subdomain routing on server.
- Configure HTTPS wildcard certificates.
- Prepare Tailwind CSS for the frontend.

### 2. Authentication & Roles
- Implement authentication system.
- Define roles: Admin, User.
- Enforce role-based access across all routes and actions.

### 3. Database Design
Design tables for:
- Users  
- Roles/Permissions  
- Themes  
- Theme Pages (static page registry)  
- Websites  
- Website Settings  
- Page Content  
- Forms  
- Form Submissions  
- SEO Metadata  
- Media Library  
- Audit Logs  
- Notifications  

---

## 🎨 PHASE 2: THEME SYSTEM

*** Theme Folder Structure ***
themes/
    category1-slug/
        theme1-slug/
            home.blade.php
            about.blade.php
            services.blade.php
            contact.blade.php
            ----
        theme2-slug/
            home.blade.php
            ---
    category2-slug/
        theme1-slug/
            home.blade.php
            ---

### 4. Theme Management (Admin)
- Create/edit/delete themes.
- Upload preview images.
- Activate/deactivate themes.
- Define pages per theme.
- Preview theme pages.

### 5. Theme Rendering Engine
- Build theme loader system.
- Load views dynamically.
- Inject website content into pages.
- Support partials/components.

---

## 👤 PHASE 3: USER MANAGEMENT

### 6. User Management (Admin)
- Create users.
- Assign roles.
- Activate/deactivate accounts.
- Reset passwords.
- Assign websites.

---

## 🌐 PHASE 4: WEBSITE MANAGEMENT

### 7. Website Creation (Admin Only)
Admin enters:
- Website name.
- Subdomain.
- Expiry date (optional).
- Select theme.
- Assign user.

### 8. Website List & Actions
- View all websites.
- Manage, suspend, extend expiry, change owner, change theme, delete.

### 9. Website Settings Panel
- General settings.
- SEO settings.
- Domain settings.
- Language and timezone.
- Homepage selection.
- Maintenance mode toggle.

---

## 📄 PHASE 5: PAGE & CONTENT MANAGEMENT

### 10. Page Registry (Per Theme)
- Page slug.
- Page title.
- Menu visibility.
- Default order.
- Page type.

### 11. Page Content Management
- Edit content of theme pages.
- Set banner image and text.
- Add content blocks.
- Reorder blocks.
- Publish/unpublish pages.

### 12. Navigation Management
- Arrange page order.
- Enable/disable menu items.
- Set homepage.
- Manage footer links.

---

## 🧾 PHASE 6: FORM SYSTEM

### 13. Form Builder
- Create forms.
- Add fields.
- Set success message.
- Configure email notifications.
- Configure if submission data go to DB or specific email address (User should be able to do this)

### 14. Form Embedding
- Insert forms on any page.
- Forms inherit website styling.

### 15. Form Submission Management
- View submissions.
- Filter by date/form.
- Export submissions.
- Delete submissions.
- Spam protection.

---

## 🔍 PHASE 7: SEO & DISCOVERY

### 16. SEO Per Page
- Meta title.
- Meta description.
- Keywords.
- Canonical URL.
- Open Graph image.
- Index/noindex toggle.

### 17. SEO System Tools
- Sitemap generation.
- Robots.txt.
- Structured data support.
- Social preview settings.

---

## ⏳ PHASE 8: EXPIRY & ACCESS CONTROL

### 18. Website Expiry System
- Daily expiry checks.
- Disable expired sites.
- Admin can extend/reactivate.

### 19. Access Restrictions
- Password protection.
- Maintenance mode.
- IP whitelist.

---

## 📊 PHASE 9: ANALYTICS & MONITORING

### 20. Analytics Dashboard
- Page views.
- Visitors.
- Top pages.
- Traffic sources.
- Form conversion rates.

### 21. Activity Logs
- Track edits, submissions, settings changes, user actions.

---

## 🔔 PHASE 10: NOTIFICATIONS & SYSTEM MESSAGING

### 22. Notification System
- Website created.
- Website expiring.
- Website expired.
- Form submissions.
- Password resets.

### 23. In-App Notifications
- Dashboard alerts.
- Admin system messages.

---

## 🛡 PHASE 11: SECURITY & PERFORMANCE

### 24. Security
- Rate limiting.
- CSRF protection.
- File upload validation.
- Malware scanning.
- Audit logs.

### 25. Performance
- Caching.
- Image optimization.
- CDN support.
- Lazy loading.
- Queue processing.

---

## 🔄 PHASE 12: BACKUP & RECOVERY

### 26. Backup System
- Automatic backups.
- Media backups.
- Website export.
- Restore system.

---

## 🧠 PHASE 13: FUTURE UPGRADE PATH

- Dynamic page creation.
- Drag-and-drop builder.
- Theme marketplace.
- Plugin system.
- Team collaboration.
- Billing & subscriptions.

---

## 🏁 FINAL DELIVERY FLOW

Admin creates theme  
→ Admin creates user  
→ Admin creates website  
→ Website goes live on subdomain  
→ User manages content, pages, forms, SEO  
→ System enforces expiry and access
