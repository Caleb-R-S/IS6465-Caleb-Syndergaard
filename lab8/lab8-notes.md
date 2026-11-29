# Lab 8 Laravel MVC

## Part 1: Run the Application

Completed ReadMe.md

## Part 2: Explore MVC

1. The business purpose the Peer Tutoring Hub supports is allowing students to schedule peer tutoring sessions and organizing and maintaining relevant scheduling information.

2. "/requests/create" is a route that is navigated to when the user clicks on "Request a Session" from the home screen.

3. The `TutoringRequestController.php` controller is responsible for supporting the actions related to tutoring requests.

4. `TutoringRequest.php` is one model used by the application. It represents all information associated with a single tutoring request.

5. `create.blade.php` is one blade template used in the app. The user creates a tutoring request using that page.

6. To create a new tutoring request, users engage with the following workflow:
    - The route: `/requests/create`
    - The controller: `TutoringRequestController.php`
    - The model: `TutoringRequest.php`
    - The view: `create.blade.php`

7. The architecture used in my course project is far simpler than this architecture, but it is also less organized. One of the benefits that Laravel provides is a very clean separation of responsabilities (app, view, database layers). One reason you are not requiring us to convert our projects to Laravel is because of the additional knowledge required for running the application (we needed an entire readme.md file to walk us through how to start the demo app).

## Part 3: Evidence of Completion

1. The Route:  
   ![Route screenshot](Screenshots/route.png)

2. The Controller:  
   ![Controller screenshot](Screenshots/controller.png)

3. The Model:  
   ![Model screenshot](Screenshots/model.png)

4. The View:  
   ![View screenshot](Screenshots/view.png)
