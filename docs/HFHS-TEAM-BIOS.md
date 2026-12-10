# HFHS Team Bios and Headshots (from Laura Johnson, Nov 30 2026)

> **Status (Dec 1 2026): entered in the local hfhsga.test database.** All five bios below are
> live on the Pegasus Staff entries, with headshots imported for Andrew, Jacob
> (branded-shirt photo; the jacket alternate is in the Media Library too), and Laura.
> A "Matt C." entry was created (menu order 4, after Andrew). Josh keeps his existing
> branded photo, Matt shows the monogram until his headshot arrives. Still waiting on
> Laura for the items in "Still missing" below. This is DB content only — it rides along
> with the database when the site is migrated to live.

Source: Laura's email "Re: HFHS Website - Preview Ready for Final Review Before Go-Live"
(staff bios zip plus headshots). The About page Team grid renders the **Pegasus Staff**
custom post type, so all of this is wp-admin content, not theme code:

| Card field | Where it goes in wp-admin (Pegasus Staff > edit) |
| --- | --- |
| Name | Title |
| Photo | Featured Image |
| Role | Staff Details > Role / Title |
| Bio | Main editor (Text tab). A filled editor replaces the three "prompt" lines |
| Order | Order attribute (menu order); falls back to date |

Use the **final** version of each bio (the top block in each of Laura's .docx files; the
"Original" block below it is the unedited draft). Paste in the Text/Code tab so the
`<p>` tags and links stay intact.

## Josh Hart (Founder & Owner)

Headshot: none yet (Laura says there is no formal one). Keep the monogram, or use a branded-shirt photo from the Drive swap Josh is handling.

```html
<p>Hi, I'm Josh Hart, owner of Hart Family of Home Services. I was born and raised in Acworth, and I've been in and out of entrepreneurship my entire life. My grandfather, uncle, mother, and father all built their own businesses from the ground up. I started HFHS as a gutter cleaning company in 2023, just like my uncle (check out <a href="https://northsidegutter.com/" target="_blank" rel="noopener">his company in Norcross</a>), and in January 2024 I moved us into home repairs. Building and fixing is truly my life's work, and I believe it's my calling to help others take care of their shelter.</p>
<p>If I were a tool on our trailer, I'd be a multi tool, because every day brings something different and I love being ready for all of it. I'd describe our culture in three words: honest, positive, and understanding. My proudest project so far is a 700-foot property line fence.</p>
<p>Outside of work, I love rock climbing, traveling, teaching yoga, building, and spending time with family and friends. At home I have 2 cats and 5 chickens, and I built my own sauna, chicken coop, and climbing wall in my backyard. You can <a href="/services/custom-projects/">see my projects here</a>, and I'm always happy to share DIY advice. When the work's done, you'll probably find me with a cheeseburger and fries.</p>
<p>If you or your family need any home repairs, <a href="/contact/">contact us</a>. We would love to serve you.</p>
```

Link note: the .docx links "see my projects here" to the old `/outdoor-dry-sauna/`. HFHS-REDIRECTS.md
already 301s that to `/services/custom-projects/` (marked a guess), so the bio links there directly. The docx
"contact us" links point to the old `/contact-us/`; the bio uses `/contact/`.

## Andrew Mignogna

Role: not stated in Laura's email or bio. Confirm the title (the preview currently lists Handyman for some staff).
Headshot: `headshots-web/andrew-mignogna.jpg` (standing portrait, branded shirt).

```html
<p>Hi, I'm Andrew Mignogna, a dedicated family man, husband, and father. My wife and child are the driving force behind everything I do, and they motivate me to deliver exceptional results every day.</p>
<p>Hart Family of Home Services makes my career truly rewarding by giving me the chance to directly impact our customers. Seeing their satisfaction after a job well done is fulfilling, whether we finished on time, went beyond what they expected, or solved a tough challenge. Pergolas are my favorite projects to be part of. I take great pride in contributing to our team's success and building lasting relationships with every client we serve. If I were a tool on our trailer, I'd be a sledgehammer, because I like to hit every job with full force. I'd describe our culture in three words: fun, family-oriented, and exciting.</p>
<p>Outside of work, I enjoy reading, gaming, playing Dungeons &amp; Dragons, diving into comics, and spending quality time with family and friends. These passions keep me inspired. And if you're buying lunch, I'll take eggplant parm.</p>
<p>Feel free to reach out. I'd be ecstatic to talk about how we can help with your next project.</p>
```

## Jacob Moore (Field Manager)

Headshot: two photos supplied, pick one. `headshots-web/jacob-moore-branded-shirt.jpg` (matches Andrew's branded-shirt look) or `headshots-web/jacob-moore-jacket.jpg` (cleaner face portrait).

```html
<p>Hey everyone, my name is Jacob Moore, and I'm the field manager at Hart Family of Home Services. I grew up in the North Georgia Blue Ridge Mountains. My grandad and father were both mechanics, so I grew up around cars, always tinkering and working with my hands.</p>
<p>I joined the business because I loved Josh's vision for the company, and I'll do my best to make it a reality. If I were a tool on our trailer, I'd be a hammer, because it's simple, dependable, and always gets the job done. I'd describe our culture in three words: reliable, hardworking, and honest. My proudest project so far was working on my parents' fence.</p>
<p>Outside of work, I enjoy playing Pok&eacute;mon cards, watching anime, and shooting billiards. My favorite food is pizza, and I'll take it with just about anything on it!</p>
```

## Matt Cobb (Exterior Washing Subcontractor & Handyman)

Headshot: **still missing** (Laura will send). Monogram shows until then.

```html
<p>Hi, I'm Matt Cobb, an exterior washing subcontractor and handyman at Hart Family of Home Services. I grew up in Roswell and now live in Acworth. I have a background in construction and materials testing, and I own an exterior cleaning company.</p>
<p>I joined HFHS to learn some new skills while contributing to another small business. My favorite work is anything on the ground, and these days that's washing, which is what I know best. If I were a tool on our trailer, I'd be the wheel, because despite being the "old man" of the crew and a bit beat up and imperfect, I keep on turning and getting the job done. I'm newer here, but I'd describe our culture in three words: camaraderie, hard-working, and fearless. So far, my favorite thing I've learned is fixing and replacing Hardie board siding and decking boards.</p>
<p>Outside of work, I love listening to, discovering, and playing music, going to a good metal show, hanging out with my pets, and tending my collection of endangered carnivorous plants. At home I have two dogs and a cat: Jaxon, a Staffordshire Terrier; Bella, a Catahoula Terrier mix; and our cat, Osiris, who responds to Kiki. When the work's done, I'll take a good medium-rare burger or steak.</p>
```

## Laura Johnson (Office Administrator & Project Coordinator)

Headshot: `headshots-web/laura-johnson.jpg`.

```html
<p>Hi, I'm Laura Johnson, the Office Administrator and Project Coordinator at Hart Family of Home Services. I grew up in Marietta and now call Acworth home. Being of service runs in my family. My father owned his own exterminating company for 30 years, and growing up I watched him build his business by taking care of people. I bring a degree in Public Relations, a background in reception, and a genuine love for helping others to everything I do here.</p>
<p>What I love most about HFHS is that every day I get to help homeowners keep their houses safe, comfortable, and looking their best. A home is where life happens, and it means a lot to me to play a part in caring for it. My favorite part of the job is project coordination, because I love keeping things organized and making sure every job runs smoothly from start to finish. One of my proudest moments here was coordinating my first commercial project, an office suite.</p>
<p>Outside of work, I love spending time with my family, cooking, baking, and crocheting. I can crochet just about anything, from blankets, hats, and scarves to stuffed animals and sweaters. I also have two sweet dogs, Millie and Sasha. I'm a big sushi fan and an even bigger coffee lover.</p>
<p>If you have a project in mind, I'd love to help you get it scheduled and coordinated. Reach out anytime!</p>
```

## Josh Dietz (General Handyman)

Source: Laura Johnson's email of Dec 8 2026 ("Here's another bio for Joshua Dietz. Headshot coming at a later date."), attachment "Joshua Dietz bio.docx". Her wording is kept as written.
Entered in the local database as Pegasus Staff entry ID 117, title "Josh D." (matching the "Josh H." / "Matt C." style), role "General Handyman" (from his bio), menu order 5 (after Matt C.). No headshot yet, so the card shows the "J" monogram.

```html
<p>Hey everyone, my name is Josh C. Dietz, and I'm a general handyman at Hart Family of Home Services. I grew up in Douglasville, but I now live in Dallas. I wanted to work with my hands, and I found this company on Indeed.</p>
<p>I love this kind of work because I get to work with my hands and be outside, and it's all good knowledge to have in the future. My favorite kind of job is most likely painting. If I were a tool on our trailer, I'd be the leaf blower, so I can blow away all of my problems. I'd describe our culture in three words: hardworking, dependable, and, in the best way, a little unhinged. I'm still fairly new, but my proudest project so far was ripping up and replacing a rotten deck.</p>
<p>Outside of work, I enjoy hanging out with friends, playing video games, and going to the soccer field. I really like heights and animals. I'm grateful for my family: my dad and mom, Greg and Michelle, my older sister Kelsey, and my younger brother Ryan, plus my dogs, Brandi and Bella. My favorite food is pizza with extra cheese!</p>
```

## Sam Crisp (Crew Lead)

Source: Laura Johnson's email of Dec 10 2026 ("Here's another bio for Sam Crisp. Headshot coming at a later date."), attachment "Sam Crisp bio.docx". Her wording is kept as written (including "handy man" as two words).
Entered in the local database on the existing Pegasus Staff entry ID 81: title changed from "Sam" to "Sam C." (matching the "Josh D." / "Matt C." style), role changed from "Handyman" to "Crew Lead" (from his bio). No headshot yet, so the card shows the "S" monogram.

```html
<p>Hey everyone, my name is Sam Crisp, and I'm a crew lead at Hart Family of Home Services. I've lived most of my life 30 minutes north of Charlotte, NC, in a town called Mooresville, and I moved to Dallas in 2025. My dad has done concrete work since the 90s, and I grew up occasionally helping him. In my early 20s, I followed a friend to install granite countertops, where I worked with a lot of builders and became intrigued with their vast knowledge and skills in overall residential construction. From there, I decided I would explore other avenues in residential construction to become more of a handy man.</p>
<p>I joined HFHS because of the crew. There's not a group of workers I've gotten along better with. My favorite kind of job is carpentry, specifically anything that has to do with a deck or framing. Wood is easy to work with, easy to cut, you don't have to be gentle with it, and mistakes are more affordable to fix compared to other materials. If I were a tool on our trailer, I'd be a grinder, because it'll cut through anything. I'd describe our culture in three words: relaxed, spontaneous, and humorous. My proudest project with us is Jan's Walkway.</p>
<p>Outside of work, I love spending time with my family. I'm also a competitive pool player, and I play guitar. I have a wife, a baby, and 2 step kids. One fun fact about me: I'm hardly seen but greatly missed (hardly seen because I'm short). My favorite food is gumbo.</p>
```

## Still missing from Laura

- Sam Crisp: headshot (bio received Dec 10 and entered)
- Josh Dietz: headshot (bio received Dec 8 and entered)
- Matt Cobb: headshot
- Josh Hart: formal headshot (optional)

The team heading on About reads "Seven family members." Josh listed seven people:
Josh Hart, Andrew Mignogna, Jacob Moore, Matt Cobb, Laura Johnson, Sam Crisp, Josh Dietz.
Entries for anyone without a bio keep showing the three italic prompt lines; leave those
Staff entries unpublished (Draft) until their bios arrive if you'd rather not show placeholders.
