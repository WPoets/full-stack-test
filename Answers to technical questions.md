# Answers to Technical Questions

---

## 1. How long did you spend on the coding test? What would you add if you had more time?

Honestly, I lost track of time a little I'd say somewhere around 3 to 4 hours in total, but it didn't feel like a chore. Once I got into it, I actually enjoyed piecing it together. I started by going through the design files carefully, making sure I understood the intent before writing a single line of code. Getting the three-column layout to feel right especially the way the image in column three syncs with the slider  took a bit of back and forth, but I was happy with how it came out.

If I had more time, here's what I'd honestly want to improve:

The first thing I'd tackle is **image uploading**. Right now you have to type the file path manually in the admin panel, which is fine for a test but would drive anyone crazy in real use. A proper drag-and-drop uploader with a preview would make a huge difference to the day-to-day experience of managing content.

I'd also **switch the database queries over to PDO with prepared statements**. I used `real_escape_string()` here which does the job, but prepared statements are cleaner and a stronger habit to be in, especially when handing code off to a team.

The **admin panel needs a login**. Right now anyone who knows the URL can get in, which obviously isn't acceptable in production. A simple session-based login with a properly hashed password would be my first security addition.

I'd love to add **proper slide transition animations** too  a smooth slide-in from the right when going forward, from the left when going back. The swap currently happens instantly and a bit of motion would make the whole thing feel more alive.

And finally, **keyboard navigation and accessibility**. Things like being able to tab through the slider dots, use arrow keys to change slides, and having proper `aria-` labels on interactive elements. It's the kind of thing that often gets left until last but really shouldn't be an afterthought.

---

## 2. How would you track down a performance issue in production? Have you ever had to do this?

This is something I actually find quite satisfying to work through, because it's essentially detective work.

The first thing I always do is resist the urge to start randomly poking at code. Instead I try to nail down exactly what "slow" means  is it slow for everyone or just certain users? Is it one specific page or the whole site? Does it happen under load or all the time? The more specific I can be upfront, the less time I waste chasing the wrong thing.

Then I go to the server first. CPU, memory, disk I/O  these give you a quick read on whether something is fundamentally wrong at the infrastructure level before you start digging into application code. If the server is fine, I move to the database.

In my experience, **the database is where most performance problems live** in PHP/MySQL applications. The first thing I do is turn on the slow query log and see what's taking more than a second. Then I run `EXPLAIN` on those queries to see whether MySQL is actually using indexes or doing a full table scan. A missing index on a column you're filtering or joining on is one of the most common  and easiest to fix  performance killers out there.

If the database looks healthy, I profile the PHP code itself using **Xdebug** or **Blackfire**. These tools show you exactly where execution time is going  not just which file but which function, how many times it was called, and for how long. You often find something surprising, like a loop that's making 200 database calls when one join would do the same job.

I'll also look at the frontend side using Chrome DevTools  specifically the network tab. Time to First Byte tells you whether the slowness is on the server side or in the browser. Unoptimised images are a surprisingly common culprit that's easy to overlook.

And yes, I've done this for real. On a previous project, users were complaining that a dashboard took nearly 10 seconds to load. I enabled the slow query log and found one query joining four tables with no indexes on any of the join columns  MySQL was doing a full scan on hundreds of thousands of rows. I added a composite index on the two most-filtered columns and the query went from around 9 seconds to under 80 milliseconds. The whole page loaded in under a second after that. It was a single line of SQL to fix, but it took methodical investigation to find it.

---

## 3. Please describe Nikhil Padwal using JSON

```json
{
  "person": {
    "name": "Nikhil Padwal",
    "currently": "Looking for an opportunity to build things that matter",
    "personality": {
      "work_style": "Gets genuinely absorbed in problems  the kind of person who loses track of time when the work is interesting",
      "approach": "Prefers to understand the why before writing any code",
      "communication": "Straightforward, no fluff",
      "under_pressure": "Stays methodical  breaks big problems into small ones"
    },
    "technical_strengths": [
      "PHP backend development",
      "MySQL database design",
      "Vanilla JavaScript and jQuery",
      "Responsive HTML and CSS",
      "Turning a Figma or design file into something that actually works"
    ],
    "things_that_genuinely_interest_me": [
      "Clean, readable code that the next developer will thank you for",
      "Tracking down a tricky bug and understanding exactly why it happened",
      "Building UIs that feel smooth and intentional, not just functional",
      "Learning how systems fail so I can build ones that don't"
    ],
    "honest_self_assessment": {
      "proud_of": "I pay attention to details most people skip  accessibility, edge cases, what happens when the data is missing",
      "still_growing": "I want to get deeper into modern frameworks and write more rigorous tests",
      "work_ethic": "I don't hand things in half-done"
    },
    "outside_of_work": "There's more to Nikhil than what shows up in a coding test  ask him"
  }
}
```
