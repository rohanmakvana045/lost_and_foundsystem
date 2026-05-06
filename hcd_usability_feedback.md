# FindIt - HCD Usability Test & Feedback Document

## Overview
This document captures the feedback and iterative improvements made during the usability testing phase (Day 3) of the FindIt Lost & Found System. The focus of this session was to evaluate the core functionality, such as submitting lost/found items with images, searching, and general navigation.

## Usability Test Objectives
1. Assess the ease of reporting a lost or found item.
2. Verify the image upload pipeline works correctly and matches user expectations.
3. Evaluate the search functionality and its relevance to users.
4. Gather feedback on the card-based layout and visual hierarchy.

## Participant Feedback summary

### 1. Item Submission (Lost & Found)
- **Observation:** Users found the forms straightforward but occasionally submitted items without an image because it wasn't clear it was supported.
- **Feedback:** "It would be great if I could attach a picture of the hydro flask I lost."
- **Action Taken:** Implemented the image upload functionality. The forms now have a file input field, and submitted items dynamically display their real images instead of placeholders.

### 2. Search and Filtering
- **Observation:** Users appreciated the dropdown filter to separate Lost and Found items.
- **Feedback:** "Searching by item name works, but I sometimes just want to see everything recently posted in a specific area."
- **Action Taken:** The search query now uses an SQL `LIKE` operator to check against `title`, `description`, and `location`. This allows users to simply type a location (e.g., "Library") and see all items reported there.

### 3. Display and Layout
- **Observation:** Users loved the glassmorphism design but mentioned that item cards looked too identical.
- **Feedback:** "All cards have the same placeholder image, it's hard to skim."
- **Action Taken:** Successfully integrated real uploaded images into the card-based UI on `search.php` and `view-item.php`. Added a fallback (emoji or default assets) for items without images.

## Areas for Future Improvement
- **Image Compression:** Implement client-side or server-side image compression to save storage space and improve page loading times.
- **Notifications:** Send an email or in-app notification to the user if a new item matches their lost report.
- **Advanced Filtering:** Add date range filters and dynamic location dropdowns derived from existing database entries.

## Conclusion
The addition of image uploads and the wildcard search significantly enhanced the user experience. The system is now fully capable of handling real-world scenarios for tracking lost and found items on campus or within the community.
