# Workshop 6: Responsive Application Report

[Download the formatted Word report](./Workshop6-Responsive-Report.docx).

## Summary

Tailwind CSS styling is applied to the shared layout, navigation, alerts, reusable form controls, authentication pages, course and student forms, listings, and detail pages. The application was tested in the integrated browser at mobile, tablet, and desktop viewport widths.

## Responsive checks

| Viewport | Course and student listings | Forms and details | Horizontal page overflow |
| --- | --- | --- | --- |
| Mobile, 375 px | Tables scroll within their containers | Single-column layout; controls fit | None |
| Tablet, 768 px | Tables remain usable | Responsive spacing and two-column detail layout | None |
| Desktop, 1440 px | Full listing layout | Content remains centered and width-limited | None |

Measured document width matched the available viewport at each size. At 375 px, the course table is 600 px wide inside a 342 px scroll container; the student table is 700 px wide inside a 326 px scroll container. This confirms the tables scroll locally instead of widening the page.

## Functional checks

- Login with the seeded admin account succeeded and opened Courses.
- All eight course/student list, create, edit, and detail routes returned HTTP 200 while authenticated.
- Invalid course and student submissions returned field-specific validation messages.
- Valid course and student records were created and then deleted; no validation-test records remain.
- The authenticated login route redirects to Courses rather than the missing `/home` route.
- Tailwind CSS compiled, Blade views cached, and PHPUnit passed: 2 tests, 3 assertions.

## Screenshots

### Login and course listing

![Login page at mobile width](./login-mobile.png)

![Course listing at mobile width](./courses-375.png)

![Course listing at desktop width](./courses-1440.png)

### Student listing across viewports

![Student listing at mobile width](./students-375.png)

![Student listing at tablet width](./students-768.png)

![Student listing at desktop width](./students-1440.png)

### Forms and detail pages

![Course form at mobile width](./course-create-375.png)

![Student form at mobile width](./student-create-375.png)

![Course details at tablet width](./course-detail-768.png)

![Student details at tablet width](./student-detail-768.png)
