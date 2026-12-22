<?php require_once __DIR__.'/news-lib.php'; ?>
<!doctype html>
<html lang="en-GB">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>BE MORE AMY — Confirmed Teams</title>
<link rel="stylesheet" href="../style.css">
<style>
.signup-list {
    margin-top:20px;
    border:2px solid #000;
    border-radius:18px;
    background:#fff;
    padding:16px;
}
.signup-entry {
    border-bottom:1px solid #ccc;
    padding:10px 0;
}
.w3w-line {
    margin-top:4px;
    font-size:0.95rem;
    line-height:1.4;
}
.w3w-line a {
    color:#000;
    text-decoration:underline;
}
.status-approved { color:green; font-weight:700; }
details[open] .menu-dropdown {display:block;}
</style>
</head>
<body>

<header class="site-header">
  <div class="header-inner">
    <div class="menu-wrap"><details><summary aria-label="Open menu">☰ Menu</summary><nav style="max-height:65vh;overflow:auto" class="menu-dropdown" aria-label="Site menu">
          <a href="index.html">Latest stories</a>
          <a href="share-story.php">Share your story</a>
          <a href="amy.php">About Amy</a>
          <a href="charities.php">Our charities</a>
          <a href="challenge.php">2026 relay — overview</a>
          <a href="route.php">Relay route &amp; legs</a>
          <a href="signup-status.php">Teams and participants</a>
          <a href="tracker.php">Baton journey</a>
          <a href="gallery.php">Relay gallery</a>
          <a href="faqs.php">Event FAQs</a>
          <a href="../wildcat/">Wildcat Hop game</a>
          <a href="contact.php">Contact</a>
</nav></details></div>
    <div class="brand">
      <a href="index.html">
        <img class="brand-logo" src="../BMAlogo.svg" width="100">
      </a>
    </div>
  </div>
</header>

<main class="page">
<h1>Teams and participants</h1>
<p>2026 relay archive · 16–23 May 2026. Times shown are the original planned times, not recorded finish times.</p>

<div class="signup-list" id="signupList">
Loading…
</div>

<div style="margin-top:20px;">
<button onclick="window.location.href='index.html'" class="btn">Return to Home</button>
</div>

</main>

<script>
const LEG_TIMES = {
    "1":{"setoff":"Sat 16 May 2026 08:00","finish":"Sat 16 May 2026 10:27"},
    "2":{"setoff":"Sat 16 May 2026 10:27","finish":"Sat 16 May 2026 13:44"},
    "3":{"setoff":"Sat 16 May 2026 13:44","finish":"Sat 16 May 2026 16:22"},
    "4":{"setoff":"Sat 16 May 2026 16:22","finish":"Sat 16 May 2026 18:33"},
    "5":{"setoff":"Sat 16 May 2026 18:33","finish":"Sat 16 May 2026 20:01"},
    "6":{"setoff":"Sat 16 May 2026 20:01","finish":"Sat 16 May 2026 21:51"},
    "7":{"setoff":"Sat 16 May 2026 21:51","finish":"Sat 16 May 2026 23:41"},
    "8":{"setoff":"Sat 16 May 2026 23:41","finish":"Sun 17 May 2026 02:14"},
    "9":{"setoff":"Sun 17 May 2026 02:14","finish":"Sun 17 May 2026 04:48"},
    "10":{"setoff":"Sun 17 May 2026 04:48","finish":"Sun 17 May 2026 07:00"},
    "11":{"setoff":"Sun 17 May 2026 07:00","finish":"Sun 17 May 2026 09:19"},
    "12":{"setoff":"Sun 17 May 2026 09:19","finish":"Sun 17 May 2026 11:53"},
    "13":{"setoff":"Sun 17 May 2026 11:53","finish":"Sun 17 May 2026 15:03"},
    "14":{"setoff":"Sun 17 May 2026 15:03","finish":"Sun 17 May 2026 16:45"},
    "15":{"setoff":"Sun 17 May 2026 16:45","finish":"Sun 17 May 2026 19:26"},
    "16":{"setoff":"Sun 17 May 2026 19:26","finish":"Sun 17 May 2026 21:31"},
    "17":{"setoff":"Sun 17 May 2026 21:31","finish":"Sun 17 May 2026 23:06"},
    "18":{"setoff":"Sun 17 May 2026 23:06","finish":"Mon 18 May 2026 01:39"},
    "19":{"setoff":"Mon 18 May 2026 01:39","finish":"Mon 18 May 2026 04:35"},
    "20":{"setoff":"Mon 18 May 2026 04:35","finish":"Mon 18 May 2026 07:42"},
    "21":{"setoff":"Mon 18 May 2026 07:42","finish":"Mon 18 May 2026 10:48"},
    "22":{"setoff":"Mon 18 May 2026 10:48","finish":"Mon 18 May 2026 12:31"},
    "23":{"setoff":"Mon 18 May 2026 12:31","finish":"Mon 18 May 2026 14:50"},
    "24":{"setoff":"Mon 18 May 2026 14:50","finish":"Mon 18 May 2026 17:45"},
    "25":{"setoff":"Mon 18 May 2026 17:45","finish":"Mon 18 May 2026 19:02"},
    "26":{"setoff":"Mon 18 May 2026 19:02","finish":"Mon 18 May 2026 21:47"},
    "27":{"setoff":"Mon 18 May 2026 21:47","finish":"Tue 19 May 2026 00:35"},
    "28":{"setoff":"Tue 19 May 2026 00:35","finish":"Tue 19 May 2026 04:15"},
    "29":{"setoff":"Tue 19 May 2026 04:15","finish":"Tue 19 May 2026 06:37"},
    "30":{"setoff":"Tue 19 May 2026 06:37","finish":"Tue 19 May 2026 09:13"},
    "31":{"setoff":"Tue 19 May 2026 09:13","finish":"Tue 19 May 2026 12:41"},
    "32":{"setoff":"Tue 19 May 2026 12:41","finish":"Tue 19 May 2026 14:53"},
    "33":{"setoff":"Tue 19 May 2026 14:53","finish":"Tue 19 May 2026 16:28"},
    "34":{"setoff":"Tue 19 May 2026 16:28","finish":"Tue 19 May 2026 19:02"},
    "35":{"setoff":"Tue 19 May 2026 19:02","finish":"Tue 19 May 2026 21:28"},
    "36":{"setoff":"Tue 19 May 2026 21:28","finish":"Wed 20 May 2026 00:24"},
    "37":{"setoff":"Wed 20 May 2026 00:24","finish":"Wed 20 May 2026 03:12"},
    "38":{"setoff":"Wed 20 May 2026 03:12","finish":"Wed 20 May 2026 06:15"},
    "39":{"setoff":"Wed 20 May 2026 06:15","finish":"Wed 20 May 2026 08:56"},
    "40":{"setoff":"Wed 20 May 2026 08:56","finish":"Wed 20 May 2026 11:51"},
    "41":{"setoff":"Wed 20 May 2026 11:51","finish":"Wed 20 May 2026 14:25"},
    "42":{"setoff":"Wed 20 May 2026 14:25","finish":"Wed 20 May 2026 16:51"},
    "43":{"setoff":"Wed 20 May 2026 16:51","finish":"Wed 20 May 2026 20:31"},
    "44":{"setoff":"Wed 20 May 2026 20:31","finish":"Wed 20 May 2026 22:57"},
    "45":{"setoff":"Wed 20 May 2026 22:57","finish":"Thu 21 May 2026 01:31"},
    "46":{"setoff":"Thu 21 May 2026 01:31","finish":"Thu 21 May 2026 04:05"},
    "47":{"setoff":"Thu 21 May 2026 04:05","finish":"Thu 21 May 2026 07:00"},
    "48":{"setoff":"Thu 21 May 2026 07:00","finish":"Thu 21 May 2026 09:34"},
    "49":{"setoff":"Thu 21 May 2026 09:34","finish":"Thu 21 May 2026 12:30"},
    "50":{"setoff":"Thu 21 May 2026 12:30","finish":"Thu 21 May 2026 14:56"},
    "51":{"setoff":"Thu 21 May 2026 14:56","finish":"Thu 21 May 2026 17:19"},
    "52":{"setoff":"Thu 21 May 2026 17:19","finish":"Thu 21 May 2026 20:36"},
    "53":{"setoff":"Thu 21 May 2026 20:36","finish":"Thu 21 May 2026 22:33"},
    "54":{"setoff":"Thu 21 May 2026 22:33","finish":"Fri 22 May 2026 00:52"},
    "55":{"setoff":"Fri 22 May 2026 00:52","finish":"Fri 22 May 2026 03:55"},
    "56":{"setoff":"Fri 22 May 2026 03:55","finish":"Fri 22 May 2026 07:13"},
    "57":{"setoff":"Fri 22 May 2026 07:13","finish":"Fri 22 May 2026 09:39"},
    "58":{"setoff":"Fri 22 May 2026 09:39","finish":"Fri 22 May 2026 12:57"},
    "59":{"setoff":"Fri 22 May 2026 12:57","finish":"Fri 22 May 2026 15:38"},
    "60":{"setoff":"Fri 22 May 2026 15:38","finish":"Fri 22 May 2026 17:49"},
    "61":{"setoff":"Fri 22 May 2026 17:49","finish":"Fri 22 May 2026 20:08"},
    "62":{"setoff":"Fri 22 May 2026 20:08","finish":"Fri 22 May 2026 22:35"},
    "63":{"setoff":"Fri 22 May 2026 22:35","finish":"Sat 23 May 2026 01:16"},
    "64":{"setoff":"Sat 23 May 2026 01:16","finish":"Sat 23 May 2026 04:19"},
    "65":{"setoff":"Sat 23 May 2026 04:19","finish":"Sat 23 May 2026 07:36"},
    "66":{"setoff":"Sat 23 May 2026 07:36","finish":"Sat 23 May 2026 10:10"},
    "67":{"setoff":"Sat 23 May 2026 10:10","finish":"Sat 23 May 2026 12:11"},
    "68":{"setoff":"Sat 23 May 2026 12:11","finish":"Sat 23 May 2026 14:00"}
};

const LEG_W3W = {
    "1":{"start":"couches.toys.bride","finish":"skunks.winks.stretcher"},
    "2":{"start":"apart.puzzle.removes","finish":"focal.burying.wove"},
    "3":{"start":"focal.burying.wove","finish":"headsets.hosts.smirks"},
    "4":{"start":"headsets.hosts.smirks","finish":"clutches.nimbly.bars"},
    "5":{"start":"clutches.nimbly.bars","finish":"leaflet.wreck.steep"},
    "6":{"start":"leaflet.wreck.steep","finish":"stutter.chain.fermented"},
    "7":{"start":"stutter.chain.fermented","finish":"puppy.barks.prices"},
    "8":{"start":"puppy.barks.prices","finish":"dilute.resettle.pilots"},
    "9":{"start":"dilute.resettle.pilots","finish":"visitors.shook.shows"},
    "10":{"start":"visitors.shook.shows","finish":"conquest.patting.overgrown"},
    "11":{"start":"conquest.patting.overgrown","finish":"pricier.warp.butchers"},
    "12":{"start":"pricier.warp.butchers","finish":"horns.normal.orbit"},
    "13":{"start":"horns.normal.orbit","finish":"emulated.formless.restored"},
    "14":{"start":"cobbled.strictest.released","finish":"glassware.pulsing.kite"},
    "15":{"start":"miss.commander.domestic","finish":"lace.award.length"},
    "16":{"start":"lace.award.length","finish":"grumble.wildfires.scripted"},
    "17":{"start":"grumble.wildfires.scripted","finish":"dealings.timidly.badminton"},
    "18":{"start":"dealings.timidly.badminton","finish":"husbands.lemmings.fidgeting"},
    "19":{"start":"vocal.inflates.takes","finish":"unimpeded.scooped.tags"},
    "20":{"start":"unimpeded.scooped.tags","finish":"dugouts.owls.sprinkle"},
    "21":{"start":"flank.path.pushover","finish":"slimming.grew.ample"},
    "22":{"start":"young.diverged.bangle","finish":"shelter.making.hobbyists"},
    "23":{"start":"leaned.cobras.regal","finish":"blessing.petrified.craziest"},
    "24":{"start":"width.exacted.steaming","finish":"snacks.take.echo"},
    "25":{"start":"snacks.take.echo","finish":"sports.stays.crazy"},
    "26":{"start":"cubes.excuse.brave","finish":"broadcast.misted.carbonate"},
    "27":{"start":"broadcast.misted.carbonate","finish":"skis.bristle.direction"},
    "28":{"start":"skis.bristle.direction","finish":"towers.glassware.sleepy"},
    "29":{"start":"plausible.frost.intervals","finish":"distracts.beaks.strength"},
    "30":{"start":"distracts.beaks.strength","finish":"fists.asking.vocals"},
    "31":{"start":"fists.asking.vocals","finish":"text.beaks.flirts"},
    "32":{"start":"text.beaks.flirts","finish":"disco.little.jotting"},
    "33":{"start":"disco.little.jotting","finish":"community.geek.repair"},
    "34":{"start":"bank.forum.organs","finish":"mildest.ghosts.workflow"},
    "35":{"start":"pioneered.scar.amounting","finish":"relegate.universe.busy"},
    "36":{"start":"relegate.universe.busy","finish":"shifting.foot.jubilant"},
    "37":{"start":"shifting.foot.jubilant","finish":"interlude.ordinary.edits"},
    "38":{"start":"interlude.ordinary.edits","finish":"dynamic.officials.index"},
    "39":{"start":"dynamic.officials.index","finish":"trying.buns.crunching"},
    "40":{"start":"trying.buns.crunching","finish":"bronze.theory.plugged"},
    "41":{"start":"bronze.theory.plugged","finish":"stones.shameless.promotes"},
    "42":{"start":"stones.shameless.promotes","finish":"threaded.using.securing"},
    "43":{"start":"threaded.using.securing","finish":"manual.blanked.insurance"},
    "44":{"start":"manual.blanked.insurance","finish":"princely.entitles.reserves"},
    "45":{"start":"princely.entitles.reserves","finish":"sues.reputable.loitering"},
    "46":{"start":"sues.reputable.loitering","finish":"briefing.wrong.explained"},
    "47":{"start":"briefing.wrong.explained","finish":"asking.conceals.penny"},
    "48":{"start":"asking.conceals.penny","finish":"healers.hiked.boats"},
    "49":{"start":"healers.hiked.boats","finish":"extremely.disco.exam"},
    "50":{"start":"extremely.disco.exam","finish":"digits.mammal.indulgent"},
    "51":{"start":"titles.video.inert","finish":"backhand.families.pity"},
    "52":{"start":"backhand.families.pity","finish":"tones.retaliate.throw"},
    "53":{"start":"tones.retaliate.throw","finish":"begun.fountain.joked"},
    "54":{"start":"begun.fountain.joked","finish":"dumplings.circle.sugars"},
    "55":{"start":"dumplings.circle.sugars","finish":"elevate.bulk.attic"},
    "56":{"start":"elevate.bulk.attic","finish":"replying.inhabited.hidden"},
    "57":{"start":"replying.inhabited.hidden","finish":"enigma.rungs.telephone"},
    "58":{"start":"enigma.rungs.telephone","finish":"regretted.jukebox.habit"},
    "59":{"start":"regretted.jukebox.habit","finish":"lake.cello.cleanest"},
    "60":{"start":"lake.cello.cleanest","finish":"lake.cello.cleanest"},
    "61":{"start":"lake.cello.cleanest","finish":"jets.node.cups"},
    "62":{"start":"jets.node.cups","finish":"rolled.fetching.sponge"},
    "63":{"start":"rolled.fetching.sponge","finish":"community.frightens.reviews"},
    "64":{"start":"community.frightens.reviews","finish":"sideboard.should.sling"},
    "65":{"start":"sideboard.should.sling","finish":"comfort.strides.hindering"},
    "66":{"start":"comfort.strides.hindering","finish":"pelted.sponge.inflating"},
    "67":{"start":"pelted.sponge.inflating","finish":"fools.culminate.takeovers"},
    "68":{"start":"fools.culminate.takeovers","finish":"festivity.campsites.crossing"},
};

function formatLegTimeShort(dateTimeStr) {
    if (!dateTimeStr) return '—';
    const parts = String(dateTimeStr).trim().split(/\s+/);
    if (parts.length < 5) return dateTimeStr;
    const day = parts[0];
    const dd = parts[1];
    const mon = parts[2];
    const time = parts[4];
    const hhmm = String(time).replace(':', '');
    return `${hhmm} ${day} ${dd} ${mon}`;
}

function getLegTiming(legNumber) {
    const key = String(legNumber);
    const t = LEG_TIMES[key] || null;
    return {
        setoff: t ? formatLegTimeShort(t.setoff) : '—',
        finish: t ? formatLegTimeShort(t.finish) : '—'
    };
}

async function loadLegMeta() {
    const res = await fetch('../ALL_COASTAL_LEGS_ENRICHED.geojson');
    const data = await res.json();
    const meta = {};

    (data.features || []).forEach(feature => {
        const props = feature.properties || {};
        meta[String(props.leg)] = {
            start: props.start || '—',
            end: props.end || '—'
        };
    });

    return meta;
}

function getLegSummary(legNumber, legMeta) {
    const timing = getLegTiming(legNumber);
    const meta = legMeta[String(legNumber)] || {};
    const start = meta.start || '—';
    const end = meta.end || '—';
    return `Leg ${legNumber}, ${timing.setoff} to ${timing.finish}, ${start} to ${end}`;
}

function renderW3WLine(legNumber) {
    const w3w = LEG_W3W[String(legNumber)] || {};
    const start = w3w.start || '';
    const finish = w3w.finish || '';

    if (!start && !finish) return '';

    const startHtml = start
        ? `<a href="https://w3w.co/${start}" target="_blank" rel="noopener">///${start}</a>`
        : '—';
    const finishHtml = finish
        ? `<a href="https://w3w.co/${finish}" target="_blank" rel="noopener">///${finish}</a>`
        : '—';

    return `<div class="w3w-line"><strong>Start W3W:</strong> ${startHtml}<br><strong>Finish W3W:</strong> ${finishHtml}</div>`;
}

function esc(s) { return String(s ?? "").replace(/[&<>"']/g, c => ({"&":"&amp;","<":"&lt;",">":"&gt;","\"":"&quot;","'":"&#39;"}[c])); }

async function loadSignups() {
    const [signupsRes, legMeta] = await Promise.all([
        fetch('../get_signups.php'),
        loadLegMeta()
    ]);

    const data = await signupsRes.json();

    const container = document.getElementById('signupList');
    container.innerHTML = '';

    if (!data.length) {
        container.innerHTML = 'No signups yet.';
        return;
    }

    data.forEach(entry => {
        const div = document.createElement('div');
        div.className = 'signup-entry';
        const legSummary = getLegSummary(entry.leg_number, legMeta);
        const w3wLine = renderW3WLine(entry.leg_number);

        if (entry.has_team_details) {
            const membersText = (entry.members || []).map(m => {
                const name = `${m.first_name} ${m.last_name}`;
                return (parseInt(m.member_index, 10) === 1) ? `${name} (TL)` : name;
            }).join(', ');

            div.innerHTML = `
                <strong>${esc(legSummary)}</strong><br>
                ${w3wLine}
                <strong>${esc(entry.display_team_name)}</strong><br>
                ${esc(membersText)}
            `;
        } else {
            div.innerHTML = `
                <strong>${esc(legSummary)}</strong><br>
                ${w3wLine}
                <strong>${esc(entry.team_leader_first_name)} ${esc(entry.team_leader_surname)}’s Team</strong><br>
                Awaiting team name and team members details
            `;
        }

        container.appendChild(div);
    });
}

loadSignups();
</script>

</body>
</html>
