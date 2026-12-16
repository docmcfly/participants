# Participants :: TYPO3 extension

Participants organizes duty rosters of clubs and volunteer organizations such as fire brigades: events are published, members are planned for them and accept or decline, and everybody sees who takes part. It consists of:

* a **duty roster** for public and internal events, as a large list, a small list or a calendar,
* a **personal duty roster**, where logged in members commit to their events,
* **commitment settings** for notifications and reminders,
* a **time out management** for absences,
* a **task force overview** (made for fire brigades).

## Change log

Not every version listed here has been released. Especially during larger restructurings, intermediate steps are listed as versions of their own, so that it stays clear how the finally released state was reached.

* 6.8.2   :: UPD : The personal duty roster shows events with an external planning link more clearly: a "Vote" button replaces the disabled participation buttons, and the linked page is displayed as a badge.
* 6.8.1   :: FIX : The iCal export uses the later of the change times of the event and of its event type as time stamp of an event. A changed title or duration of the event type is recognized by calendar programs now.
* 6.8.0   :: UPD : **The event type has a usual duration (in minutes).** An event takes it over ("Like the event type...") or has its own duration, now in minutes (up to 28 days), too. The end time in the list (with the date, if the event ends on another day), the calendar, the interface for cy_lending and the iCal export use the effective duration; events over midnight get the correct end in the iCal export. The duration of an event type is set when it is created; changes are made in the new tab "Adjust events" (see "Duration of the event types"). Workspaces (`versioningWS`) are no longer supported. **After the update run the database comparison and directly after it the upgrade wizard "Participants: convert the duration of the events into minutes" (make a backup first). Afterwards the event types show a duration of 0 minutes until you set it (see below).**
* 6.7.0   :: FIX : Cancellations work again: for canceled, hidden and deleted events, users who accepted get the mail about canceled events and their answer becomes "not yet set". Nobody is planned for such events.
* 6.6.0   :: UPD : **Planning: "reset" now works like creating the commitments again. All previous answers of future events are discarded, including acceptances and refusals.** Users who want mails are informed about every changed answer.
* 6.5.0   :: UPD : Planning: "I am absent" is not overwritten by a changed planning. During a time out the planning does not set "I am involved" by itself.
* 6.4.5   :: FIX : Security: a single calendar entry can only be downloaded for an own commitment.
* 6.4.4   :: DOC : The documentation is restructured and extended (installation, configuration, plugins, usage, known issues).
* 6.4.3   :: FIX : Spelling and wording of English and German texts corrected.
* 6.4.2   :: FIX : Translations: missing headings and field labels added (task force overview, calendar settings of the duty roster, several backend labels), the reason "currently off duty" has a name again, language files normalized, unused keys removed.
* 6.4.1   :: MTN : The metadata is only in `composer.json`; `ext_emconf.php` is removed.
* 6.4.0   :: UPD : **Breaking change:** The static TypoScript template is replaced by the site set `cylancer/participants`. Add the set to your site and remove "Participants" from the included static templates of your TypoScript record. The old constants `plugin.tx_participants_*` had no effect before and are removed.
* 6.3.1   :: FIX : Security: the server checks the permissions "can view members" and "can view currently off duty" before it delivers the member lists.
* 6.3.0   :: UPD : The frontend works without jQuery. Scripts are files of their own and get their values from `data-*` attributes. **Own templates which rely on the jQuery delivered by this extension must include jQuery themselves; own copies of the calendar and duty roster templates must be adapted.** Security: event titles and groups are inserted into the calendar as plain text. The English calendar works again. Plain HTML root tags, styles of the task force overview moved into the style sheet, labels of the time out form fixed.
* 6.2.0   :: UPD : A user counts as off duty only while the flag is set and the date "off duty until" is empty or not yet over (planning, member lists, task force overview; requires usertools 5.2). **Users with an expired date are planned again.**
* 6.1.4   :: FIX : Security: the server rejects changes of the participation for past, canceled and externally planned events.
* 6.1.3   :: FIX : Reminder mails are only sent if "enable reminder" is set in the scheduler task (before, they were always sent). The reminder mail shows the event description. The calendar setting for the appointment counter works. Deleting without a valid time out no longer ends in a fatal error. `Event::setPublicDescription()` accepts text. All participation buttons are disabled by the same condition.
* 6.1.2   :: FIX : Security: names in the member list of the personal duty roster are inserted as plain text (cross-site scripting).
* 6.1.1   :: MTN : Mails are created with the TemplatedEmailFactory and the mail template paths use numeric keys. The planning logic moved into a service with dependency injection. `FrontendUserService` returns `null` instead of `false` if nobody is logged in. No implicitly nullable parameters.
* 6.1.0   :: UPD : The planning task is a native scheduler task with page and user selectors (the additional field provider is removed). Check the stored task settings after the update. TCA cleanup for TYPO3 14.3; the empty tab in the event form is removed.
* 6.0.1   :: FIX : TYPO3 14.3: replace the removed magic repository finders, adapt both ViewHelpers to Fluid 5 and declare the ViewHelper namespace in the user card partial.
* 6.0.0   :: UPD : **Breaking change:** Update to TYPO3 14.3 (work in progress, do not use yet). Requires usertools 5.1 and bootstrap_package 16. Updates are only supported from 5.11.x: update to 5.11 first. Plugins and FlexForms use the current registration; the empty `ext_tables.php` is removed.

<details>
<summary>Older versions (before 6.0.0)</summary>

* 5.11.5  :: FIX : Browser cache destroes the personal duty roster?
* 5.11.4  :: FIX : It was a mistake that the 'ignore enabled' flag was set to 'true'.
* 5.11.3  :: CLN : Clean code.
* 5.11.2  :: RMV : Removes the oversized page repository from the scheduler task validation.
* 5.11.1  :: FIX : The planer task can work with email free users and a missing error text is added.
* 5.11.0  :: UPD : Release the bootsrap version 16
* 5.10.0  :: UPD : The calendar can render canceled events and the event color style is adjusted.
* 5.9.1   :: UPD : Update of the calendar library.
* 5.9.0   :: UPD : The duty calendar: You can set the 'date has an appointment' color and choose whether to display the appointment count.
* 5.8.1   :: FIX : The duty calendar displays open-ended events correctly.
* 5.8.0   :: ADD : Add  the duplicate button for events.
* 5.7.18  :: UPD : Update calendar.js
* 5.7.17  :: FIX : Personal duty roster getMemebers worsk as expected.
* 5.7.16  :: FIX : Duty roster does not start with today and the duty roster ical download worsk as expected.
* 5.7.15  :: CLN : Clean the code.
* 5.7.14  :: UPD : Update calendar.js
* 5.7.13  :: FIX : Translation fix.
* 5.7.12  :: UPD : The duty roster event detail rendering in the calendar view.
* 5.7.7   :: FIX : The duty roster event description rendering misstake.
* 5.7.6   :: FIX : The duty roster (calendar) takes the login status into account.
* 5.7.3   :: FIX : Remove copy paste misstake.
* 5.7.2   :: UPD : The duty roster takes the login status into account.
* 5.7.1   :: FIX : Optimize the layout of the duty roster target groups list.
* 5.7.0   :: UPD : The appointment symbol in the calendar view of the duty roster can be assigned.
* 5.6.1   :: FIX : Remove public color value.
* 5.6.0   :: ADD : The event types has a color.
* 5.5.7   :: FIX : Fix the reasonsForPreventionAction hook.
* 5.5.6   :: RMV : Remove the oldschool page types for ajax connections (personal duty roster).
* 5.5.5   :: FIX : A commitment state is an int and not a bool.
* 5.5.4   :: FIX : Fix the controller with a connect to the abstract action controller.
* 5.5.3   :: FIX : Remove dummy headline.
* 5.5.2   :: FIX : Calendar entry titles does not contains html tags.
* 5.5.1   :: FIX : Fix the public description view in the calendar view.
* 5.5.0   :: RMV : Remove the oldschool page types for ajax connections.
* 5.4.0   :: ADD : Add a duty roster calendar view.
* 5.3.1   :: UPD : Fix the dependency to the usertools extension.
* 5.3.0   :: ADD : You can mark an event as "open-ended event".
* 5.2.0   :: ADD : New option: Display the endtime of the events.
* 5.1.1   :: FIX : The "set value" for "link to an external event planning" is not checked if you create a new event.
* 5.1.0   :: UPD : The personal duty roster supports external planning links.
* 5.0.3   :: FIX : Add missing tstamp in the event model for ics export.
* 5.0.2   :: FIX : Fix and update the TCA fe_groups and fe_users integration
* 5.0.1   :: UPD : Update (cleaning) TCA configuration
* 5.0.0   :: UPD : Update to TYPO3 13.4.0
* 4.1.1   :: FIX : Personal duty roster: Added missing gray line if the event is cancelled.
* 4.1.0   :: UPD : You can hide the target group in the duty roster.
* 4.0.5   :: UPD : Resort the columns of the dutyroster.
* 4.0.4   :: UPD : THe event types are sorted by alphabet in the event BE form.
* 4.0.3   :: FIX : PersonalDutyRoster -> fix the progess bars counter if the user has changed its commitment.
* 4.0.2   :: CHG : Change the small duty roster output.
* 4.0.1   :: FIX : Fix colors of next event in the duty roster and update the bootstrap package to 14.0.0
* 4.0.0   :: UPD : Update to TYPO3 12.4.0
* 3.8.0   :: Add : The personal roster contains new links for downloading the iCal files of individual events.
* 3.7.11  :: Fix : Repair the commitment description text output.
* 3.7.10  :: Fix : Repair the (personal) duty roster iCal export file: simple blank lines are not allowed. iCal needs a special coding.
* 3.7.9   :: Fix : Fix the default user setting for automatic apply commitments.
* 3.7.8   :: Fix : Fix the return value type in the frontend user service.
* 3.7.7   :: Fix : Adapts the personal duty roster folter column counts.
* 3.7.6   :: Fix : Link from TaskForceOverview to the user list.
* 3.7.5   :: Fix : Frontend user service: Better handling of simulated users.
* 3.7.4   :: Fix : Timeout management: You can only delete a period only without exceptions if the user is logged in.
* 3.7.3   :: Fix : Duty roster excepts events with a null time.
* 3.7.2   :: Fix : Event description is not displayed in the list view if the event is hidden (disabled).
* 3.7.1   :: Fix : Add missing lanugage setting in the event and event type record.
* 3.7.0   :: Chg : Switch to the new reason for prevention service api.
* 3.6.6   :: Add : Personal duty roster -> disabled buttons are grey.
* 3.6.5   :: Fix : Optimize the commitment description text output.
* 3.6.4   :: Fix : Correct the commitments calculation when the scheduling is changed.
* 3.6.3   :: Fix : The list of members also contains appointment commitments from persons who are not registered.
* 3.6.2   :: Update : Adds "only scheduled events" filter for personal duty roster.
* 3.6.1   :: Update : Displays the undecideds in the members list.
* 3.6.0   :: Update : Add a unknwon state in your personal duty roster.
* 3.5.1   :: Fix : Fix the event sorting.
* 3.5.0   :: Undo : Remove the trying of time as integer in the database. (don't use 3.4.* !)
* 3.4.1   :: Fix: Fix the timzone handling in the converter wizzard.
* 3.4.0   :: Add: Add an reasons for prevention service (interface for the lending extension connection).
* 3.3.2   :: Fix: Event begin time and begin date stored as integer.
* 3.3.1   :: Fix: Update the usertools dependency.
* 3.3.0   :: Fix: Repair the plugin configuration / registry.
* 3.2.10  :: Fix: Fix the exception if no events exists in the futrue.
* 3.2.9   :: Fix: Make the plannig status visible.
* 3.2.8   :: Fix: Move the horizonal line in the personal duty roster.
* 3.2.7   :: Add: Reminder mail has a target link now. (and small fixes)
* 3.2.6   :: Add: Personal commitment settings : Visiblity of the "Automatic apply commitments"
* 3.2.5   :: Fix: Timeout management -> fix the jQuery file name
* 3.2.4   :: Fix: DutyRoster large -> fix the jQuery file name
* 3.2.3   :: Fix: DutyRoster small -> remove line breaks
* 3.2.2   :: Fix: PersonalDutyRoster collapsing members list
* 3.2.1   :: Fix: PersonalDutyRoster broken jquery link
* 3.2.0   :: Update: Bootstrap dependencies to version 13.0.* / Update jQuery
* 3.1.8   :: Change: PersonalDutyRoster -> Events from the previous day are still displayed only for "can members see" user
* 3.1.7   :: Change: Icons
* 3.1.6   :: Add: PersonalDutyRoster -> Events from the previous day are still displayed
* 3.1.5   :: Fix: PersonalDutyRoster -> fix the progess bars.
* 3.1.4   :: Add: Add an backend switch for the auto scroll function.
* 3.1.3   :: Add: Auto scroll to the current event in the big duty roster list.
* 3.1.2   :: Fix: The personal reminder does not remind canceled event.
* 3.1.1   :: Change: The personal reminder setting default is enabled.
* 3.1.0   :: Add: The personal roster planner has a new user event reminder function.
* 3.0.6   :: Fix: PersonalDutyRoster -> change the date output format for old SAMSUNG cell phones
* 3.0.5   :: jquery 3.4.1 -> 3.6.1
* 3.0.x   :: Migragtion: Port to TYPO3 11.5
* 2.0.7   :: Functional update: if user commitment is not changable, if the event is started or in the past.
* 2.0.6   :: Fix: The little duty roster displays only current and future events.
* 2.0.5   :: Fix: Repair the personal duty roster iCal export file (wrong: "VTIMEZONE + SPACE" is not allowed.)
* 2.0.4   :: Fix: Add missing crdate in the iCal export file
* 2.0.3   :: Fix: Add missing translation of personal duty roster frontend plugin.
* 2.0.2   :: Fix: Remove dubug outputs.
* 2.0.1   :: Fix: Duty roster planning task form: the front end user groups are save wrong.
* 2.0.0   :: Vollständiger Umbau der Eventstruktur. Diese Basiert nicht mehr auf der "news"-Erweiterung

</details>

## Requirements

* TYPO3 14.3 (classic installation or Composer)
* PHP 8.2 or newer
* Extension "usertools" 5.2 or newer
* Extension "bootstrap_package" 16
* The system extension "scheduler"

Updates are only supported from version 5.11.x. Update an older installation to 5.11 first.

## Limitations

* Everything except the public part of the duty roster needs a logged in website user.
* Events are planned for users because of their website user groups. Time outs do not change whether a user is planned.
* The calendar loads its data with JavaScript.

## Installation

1. Install and activate "usertools" and then "participants".
2. Update the database schema (Admin Tools > Maintenance > Analyze database).
3. Activate the site set (below) and clear all caches.

### Activate the site set

1. In the backend open "Sites", edit your site and add the set "Participants" (`cylancer/participants`). It includes the set of "usertools".
2. If you used an older version: edit your TypoScript record and remove "Participants" from the included static templates.

### Mail

The extension sends mails with the sender address of your TYPO3 installation (`[MAIL][defaultMailFromAddress]`). Set an address of your own domain, and ask your hosting provider whether SPF and DKIM (records which prove that your server may send mails for the domain) are set up. Otherwise mails may be treated as spam.

## Configuration

### Folders and records

Create folders (SysFolder) for the events and for the commitments. They can be separate from the folders of website users and groups.

| Record | Purpose |
|---|---|
| Event type | Name, color, public or internal, and the website user groups which are concerned |
| Event | Date, time or full day, duration (own or like the event type) or open end, event type, description, public description, additional groups, cancellation, link to an external planning |
| Commitment | Answer of one user for one event; created by the planning task |
| Time out | Absence of a user with a reason |

Events can be duplicated in the list module.

### Duration of the event types

Every event has a **duration** (end time of the list, calendar, iCal export and interface for cy_lending). The event decides where it comes from:

* **Own duration**: the event has its own duration in minutes (up to 28 days).
* **Like the event type...**: the event follows the usual duration of its event type. If the event type has no duration (0 minutes), the own duration of the event counts. The event form shows the duration of the selected event type.

Events "without an end" are only displayed without an end; iCal export and interface still work with the effective duration.

**Set the duration.** When an event type is created, its duration can be entered. It stays editable as long as no event uses the event type. Afterwards it is read only. A changed duration changes **all events that inherit it, past events too**. That is why changes are made in the tab **Adjust events** (only visible for existing event types and only for users who got the fields, see below):

| Field | Meaning |
|---|---|
| New duration in minutes | The new usual duration. Empty: nothing is changed. The other fields are only used together with a new duration. |
| Hold the events that inherit the duration at the old duration | The inheriting events get the old duration as their own duration and do not follow the event type any more. |
| Only events before | Optional date for "hold": only events before this date are held. Empty: all inheriting events, future ones too. |
| Set existing events with the new duration to inherit | Events with an own duration equal to the new duration follow the event type from now on. Their duration does not change. |

Order: first the events are held, then the new duration is set, then events are set to inherit. After saving a message shows how many events were changed (it is also written to the backend log, not to the history of the single events). Saving can take longer with many events. Clear the page cache afterwards, so that the frontend shows the new end times.

Typical cases (duration 3 h, new 2 h):

* *Editors entered 2 h by hand in the events:* set the new duration 2 h, tick "hold" (no date) and "set existing events ... to inherit". Events that inherited 3 h keep 3 h, events with 2 h follow the event type from now on.
* *From a date on the event type lasts 2 h:* new duration 2 h, tick "hold" and enter the date. Earlier events keep 3 h, the others follow the event type.
* *Editors changed the duration by mistake:* set the old duration back (new duration, nothing ticked), then change it again with the options you need.

**Permissions.** All fields of the tab "Adjust events" are exclude fields. Admins always see them; for other backend user groups activate them one by one (group record, "Access Lists", "Allowed excludefields", table "Event type"). Whoever may change the duration should get all four fields: with the new duration alone, every inheriting event follows, past events too. Examples:

* *Editors:* no fields. They set the duration when they create an event type and can work with the own duration of the events.
* *Technical editors:* all four fields. They can weigh up the consequences and change durations without admin rights.
* *Trivial variant:* nobody except admins gets the fields.

Without the fields nobody can change the duration of an event type that is in use; the field is read only and the server drops changes (without an error, the other input is saved).

Known limits: the planning checks time outs only for the day an event starts, also for events over several weeks. The iCal export does not know changes of the title of a website user group. Existing event types show 0 minutes after the update and need a duration (see above).

### Website users and groups

Groups decide who is planned: a user is planned for an event if one of the user's groups (including its subgroups) is selected in the event or in its event type. Website groups have the additional field "Acronym". The website user record shows the user's settings of this extension.

A user counts as **off duty** (field of "usertools") while the flag is set and the date "off duty until" is empty or not yet over. Off duty users are not planned.

### Scheduler task

Create the task "Planning of the personal duty rosters" and run it regularly, for example once a day. Without it there are no commitments, mails or reminders.

| Field | Meaning |
|---|---|
| Storage of the commitments | Folder in which the commitments are created |
| Duty roster folders | Folders with the events |
| Website user folders | Folders with the users to plan |
| Website user group folders | Folders with their groups |
| Specified users | Optional: plan only these users |
| Reset the user commitments | Recalculate the planning of all future commitments |
| Enable reminder | Send reminder mails for the events of the next day |
| Page of the personal duty roster | Target of the link in the mails |
| Site | Site used to build the links |

The task creates missing commitments for future events and updates the planning of existing ones.

The planning only sets "I am involved" by itself, and only in these cases:

| User applies the planning data and is planned | Time out on that day | Answer before | Answer after |
|---|---|---|---|
| yes | no | new or not yet set | I am involved |
| yes | no | I am involved | I am involved |
| yes | no | I am absent | I am absent |
| yes | yes | any | unchanged, new events are "not yet set" |
| no | any | any | unchanged, new events are "not yet set" |

**Canceled, hidden or deleted events:** users who accepted get a mail about the canceled event (if they want mails), their answer becomes "not yet set". Other answers stay. Nobody is planned for the event, and there is no reminder. If a cancellation is taken back, this counts like a newly planned event.

Losing the planning never changes an answer.

**Reset** works like creating the commitments again: all previous answers for future events are discarded (also refusals), then the rules for new commitments apply. This cannot be undone. It is meant for a manual run: enter the users in "Specified users", switch "Reset" on, execute the task by hand, then switch back to normal operation (reset off, specified users empty). **If no users are specified, everybody is reset, and while the switch stays on this happens on every run.** Switch it off after use. Users who want it get a mail about new, changed and canceled events.

Reminder mails go to users who accepted an event of the next day and switched the reminder on in their commitment settings. They are sent on **every run** of the task while "Enable reminder" is set. Run a task with reminders only once a day.

## Add the plugins to your website

Add the content element from the group "Participants" and choose the folder with the records in the field "Record storage page" of the element (the duty roster needs the folders with the events).

| Plugin | Login | Purpose |
|---|---|---|
| Duty roster | optional | Shows the events; without login only public ones |
| Personal duty roster | required | Accept or decline events, see who takes part, download calendar entries |
| Commitment settings | required | Personal settings for planning, mails and reminders |
| Time out management | required | Enter and delete absences |
| Task force overview | required | Overview of the members by function and absence |

### Plugin settings

**Duty roster**

| Setting | Meaning |
|---|---|
| Render type | Small, large or calendar |
| Count of events (small) | Number of upcoming events, default 5 |
| Event type color (small, large, calendar) | Use the color of the event type |
| Hide the target groups | Large list without the groups |
| Display the end time | Large list shows the end of events |
| Automatic scrolling | Large list jumps to the current event |
| Calendar initial settings | Start with today or a fixed date; limit the months relative to it or to the current year |
| Fixed calendar start date | Start date for the "fixed date" modes |
| Months back / forward | Default 1 and 12, -1 means unlimited |
| Appointment symbol and color, appointment counter | Marking of days with events |

**Personal duty roster**

| Setting | Meaning |
|---|---|
| Visible target groups | Groups whose events are shown |
| Optionally hidden target groups | Groups which a user may hide in the filter |
| Duty roster folders | Folders with the events |
| Planning folder | Folder of the commitments, the same as in the scheduler task |
| Can view the members | Group which may see who takes part |
| Can view "currently off duty" | Group which sees this note in the member list |
| Display the scheduled state with external planning | Show "Scheduled" / "Not scheduled" also for events with an external planning link. If disabled, "External page:" is shown instead |

**Commitment settings:** "Enable automatic apply commitments" lets users choose that planned events are accepted automatically.

**Time out management:** "Reasons" is the list of selectable reasons, one per line.

**Task force overview:** groups for the local fire chief, the deputy, the group leaders, the two duty groups, special forces and members without digital signal unit; pages of the task force list and the user profile; background colors for special forces and the active duty group; the group which may see off duty members.

### Own templates

Set the paths to your templates, partials and layouts in the site settings of the set. The frontend works without jQuery; copies of older templates must be adapted.

## Using

### Duty roster

Visitors see the public events, logged in users also the internal ones. The duty roster can be downloaded in iCal format. In the calendar a click on a day shows the details.

### Personal duty roster

Each event shows whether you are scheduled. Choose "I am involved" or "I am absent"; the choice is saved immediately. Past, canceled and externally planned events cannot be changed. Events with an external planning link show a "Vote" button that opens the linked page. With the permission you can open the list of members. The filter hides groups or shows only scheduled events. Events can be downloaded as calendar entries (ICS).

### Time outs

Enter start, end and reason. If the option to update the commitments is set, your **accepted** events in this period are changed to "I am absent". Deleting a time out does not restore them. Later events in this period stay "not yet set".

### Task force overview

Shows the members by function. Members with a current time out are listed under their reason, off duty members with an end date under "Currently off duty" (only for permitted users).

## Known issues

* Off duty users without an end date are not listed in the task force overview.
* Calendar: "Today" does not load events again; with a fixed start date the current month can be empty.
* Calendar: an event which ends at 0:00 is also shown on the following day.
* The permissions of the member list are read from the content element named in the request. With several personal duty roster elements with different permissions, the most permissive one counts for users who are allowed there.
* Time out form: after a validation error the first reason is selected again.
