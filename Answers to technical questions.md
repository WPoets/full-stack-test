# Answers to Technical Questions

## 1. Time Spent & Future Enhancements

### Time Spent
I spent approximately **7.5 hours** implementing this solution from scratch (excluding setting up local service configurations), spanning DB schema design, MVC architecture backend, AJAX security endpoints, custom styling, and responsive Slick slider integration.

### What I would add if I had more time:
If I had additional time, I would implement the following production-grade features:
1. **User Authentication & RBAC**: Wrap the admin dashboard in a secure login system with Role-Based Access Control (RBAC) to ensure only authorized admins can access CRUD endpoints.
2. **Image Optimization & WebP Conversion**: Process uploaded images on-the-fly using PHP's GD library or Imagick to auto-resize, compress, and convert them to next-gen formats like `.webp` to improve page load speed.
3. **Advanced Drag-and-Drop Sorting**: Integrate HTML5 or jQuery UI drag-and-drop directly on the lists to reorder rows visually and trigger AJAX updates automatically, instead of using sort input fields and arrow buttons.
4. **Caching Layer**: Implement Redis or Memcached to cache the categories and slides data, invalidating the cache only when CRUD operations occur. This eliminates database hits on public requests.
5. **Comprehensive Unit/Integration Testing**: Add PHPUnit tests for the controller actions and models, and Cypress or Playwright tests for frontend user interactions.

---

## 2. Tracking Down Production Performance Issues

### Methodology
To identify and resolve performance bottlenecks in production, I would follow these structured steps:

1. **Database Query Profiling**:
   - Enable MySQL **Slow Query Logs** with a threshold (e.g., queries taking > 1 sec).
   - Use `EXPLAIN` or `EXPLAIN ANALYZE` on identified slow queries to check index utilization, joins, and table scans.
   - Monitor connection pools and database CPU/RAM utilization.
2. **Application Profiling**: Use PHP profilers like **Xdebug** or **Tideways / Blackfire.io** in a staging environment reproducing production loads to trace exact function calls, CPU usage, and memory allocations.
4. **Server Resource Utilization**: Analyze server metrics (CPU, RAM, disk I/O, network) using tools like `top`, `htop`, `vmstat`, and check Apache/Nginx error logs.
5. **Frontend Performance Analysis**: Run Lighthouse or WebPageTest audits to verify asset size, bundle sizes, caching headers, CDN usage, and main-thread blocking time.

### Personal Experience
Yes, I have diagnosed performance bottlenecks in production before. On one occasion, a dashboard page was timing out for enterprise accounts. By running MySQL's slow query log, we found a query that did multiple nested joins on unindexed tables. Adding composite indexes and replacing N+1 query loops in PHP with unified JOIN queries reduced page load times from 12+ seconds to under 200 milliseconds.

---

## 3. Describe Yourself Using JSON

```json
{
  "name": "Pratik Pawar",
  "title": "Full Stack Software Developer",
  "expertise": {
    "backend": ["PHP (OOP, MVC, Laravel)"],
    "frontend": ["HTML5/CSS3", "JavaScript (ES6+, jQuery)", "Angular", "Bootstrap"],
    "databases": ["MySQL"],
    "devops": ["Docker", "AWS", "CI/CD (GitHub Actions, GitLab CI)"]
  },
  "attributes": {
    "problem_solver": true,
    "quality_focused": true,
    "security_mindful": true
  },
  "hobbies": [
"Traveling",
"Playing Cricket",
"Exploring new technologies"
  ]
}

