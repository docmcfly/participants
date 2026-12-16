/**
 *
 * This file is part of the "Participants" Extension for TYPO3 CMS.
 *
 * For the full copyright and license information, please read the
 * LICENSE.txt file that was distributed with this source code.
 *
 * (c) 2025-2026 C. Gogolin <service@cylancer.net>
 *
 */

// Personal duty roster: saves the attendance and loads the member lists. All texts come from data-* attributes.
(() => {
    // reload if the page comes from the back/forward cache
    window.addEventListener('pageshow', (event) => {
        if (event.persisted) {
            window.location.reload()
        }
    })

    const post = (form) => fetch(form.getAttribute('action'), {
        method: 'POST',
        cache: 'no-store',
        headers: { 'X-Requested-With': 'XMLHttpRequest' },
        body: new URLSearchParams(new FormData(form)),
    }).then((response) => {
        if (!response.ok) {
            throw new Error('HTTP ' + response.status)
        }
        return response.json()
    })

    const init = (root) => {
        const texts = root.dataset
        const byId = (id) => root.querySelector('#' + id)

        const heading = (text) => {
            const element = document.createElement('strong')
            element.textContent = text
            return element
        }

        // Names are inserted with textContent, so they are never interpreted as HTML (XSS).
        const memberList = (members) => {
            const list = document.createElement('ul')
            for (const member of members) {
                const item = document.createElement('li')
                item.textContent = member.first_name + ' ' + member.last_name
                if (texts.offDuty && member.currently_off_duty == 1) {
                    item.textContent += ' ' + texts.offDuty
                }
                list.appendChild(item)
            }
            return list
        }

        const showMembers = (container, response) => {
            if (response.members != null) {
                container.replaceChildren(memberList(Object.values(response.members)))
            } else {
                const list = document.createElement('ul')
                list.appendChild(document.createElement('li')).textContent = texts.nobody
                container.replaceChildren(list)
            }
            for (const [members, label] of [[response.dropouts, texts.dropouts], [response.undecideds, texts.undecideds]]) {
                if (members != null && Object.keys(members).length > 0) {
                    container.append(heading(label), memberList(Object.values(members)))
                }
            }
        }

        const loadMembers = (eventUid, refresh = false) => {
            const container = byId('members_list_' + eventUid)
            const form = byId('member_list_' + eventUid)
            // "collapsing" is set by Bootstrap while the list is being opened or closed
            if (!container || !form || !(refresh || container.classList.contains('collapsing'))) {
                return
            }
            post(form)
                .then((response) => showMembers(container, response))
                .catch((error) => {
                    console.log(error)
                    container.replaceChildren()
                })
        }

        const savePresent = (form) => {
            const eventUid = form.dataset.eventUid
            post(form)
                .then((response) => {
                    const counts = response.counts
                    const progress = byId('progressbar_' + eventUid)
                    if (progress) {
                        progress.textContent = counts.displayPercent + '%'
                        progress.style.width = counts.presentPercent + '%'
                    }
                    const overProgress = byId('overProgressbar_' + eventUid)
                    if (overProgress) {
                        overProgress.style.width = counts.presentOverPercent + '%'
                    }
                    const count = byId('presentCount_' + eventUid)
                    if (count) {
                        count.textContent = counts.presentCount
                    }
                    const description = byId('event_' + eventUid + '_radioDescription')
                    if (description) {
                        const labels = { '-1': texts.descriptionUnknown, 0: texts.descriptionAbsent, 1: texts.descriptionIn }
                        description.textContent = labels[response.present] ?? '???'
                    }
                    loadMembers(eventUid, true)
                })
                .catch((error) => console.log(error))
        }

        for (const form of root.querySelectorAll('form[data-js="present-form"]')) {
            form.addEventListener('change', () => savePresent(form))
        }
        for (const button of root.querySelectorAll('[data-js="member-button"]')) {
            button.addEventListener('click', () => loadMembers(button.dataset.eventUid))
        }
    }

    document.querySelectorAll('.js-personalDutyRoster').forEach(init)
})()
