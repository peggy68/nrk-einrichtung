/* Neuro-Typ-Quiz von Neuro Reitkonzept. Läuft komplett im Browser, speichert und sendet nichts. */
(function () {
	'use strict';

	var TYPES = {
		V: {
			name: 'Visueller Typ', lower: 'visueller Typ', short: 'Visuell',
			text: 'Dein stärkstes System ist das Sehen. Im Sattel orientierst du dich über Blickpunkte, Linien und räumliche Bilder. Wenn dein Blick klar und weit ist, fließt dein Reiten. Wenn er klebt oder starrt, stockt alles. Du lernst am schnellsten durch Beobachtung, Demonstration und Vorstellung. Der innere Film läuft bei dir ständig. Unter Druck wird dein Blick eng und fixiert, und das überträgt sich direkt auf Sitz und Einwirkung. Deine Stärke ist die Raumwahrnehmung und die präzise Linienführung.',
			plus: ['Schnelle Orientierung in der Bahn und im Viereck', 'Präzise Linienführung durch bewusste Blicksteuerung', 'Starke Vorstellungskraft: Visualisierungstraining wirkt schnell', 'Guter Überblick über komplexe Aufgaben und Prüfungsaufgaben'],
			minus: ['Der Blick klebt am Pferdehals oder starrt auf Hindernisse', 'Ablenkungen wie Zuschauer oder eine neue Reithalle führen schnell zu Konzentrationsverlust', 'Neigung zum Überfokussieren: Das Gesamtbild geht verloren']
		},
		W: {
			name: 'Vestibulärer Typ', lower: 'vestibulärer Typ', short: 'Vestibulär',
			text: 'Dein Gleichgewichtssystem ist der Dirigent deines Reitens. Du spürst sofort, wenn etwas mit der Balance nicht stimmt, bei dir oder beim Pferd. Bewegung ist deine Sprache, Rhythmus ist dein Zuhause. Du sitzt am besten, wenn du die Bewegung des Pferdes nicht kontrollierst, sondern ihr vertraust. Unter Stress suchst du instinktiv Halt: am Zügel, im Steigbügel, durch Anpressen. Genau das bewirkt das Gegenteil von dem, was du willst. Deine natürliche Stärke ist das mitschwingende, bewegungsnahe Reiten.',
			plus: ['Natürliches, bewegungsnahes Sitzen ohne bewusstes Nachdenken', 'Schnelle Anpassung an veränderte Bewegungsrhythmen', 'Feines Gespür für Takt, Rhythmus und Gleichmäßigkeit der Gänge', 'Lernt durch Ausprobieren und körperliche Erfahrung am schnellsten'],
			minus: ['Bei Ungleichgewicht sofortige Stressreaktion: Festhalten statt Loslassen', 'Neigung, im Sitz auszugleichen, statt das Pferd zu korrigieren', 'Schwierigkeit, in Spannungsmomenten den Sitz bewusst loszulassen']
		},
		P: {
			name: 'Propriozeptiver Typ', lower: 'propriozeptiver Typ', short: 'Propriozeption',
			text: 'Du besitzt eine außergewöhnliche Körperwahrnehmung. Dein Nervensystem registriert jede kleinste Muskelspannung, jede Gewichtsverlagerung im Pferd und jede Veränderung im Kontakt, oft bevor du darüber nachdenken konntest. Diese Tiefensensibilität ist deine Superkraft als Reiter. Die Kehrseite: Du spürst auch jede Unruhe des Pferdes unmittelbar und erzeugst manchmal selbst Spannung, weil du zu viel halten und kontrollieren willst. Deine Verbindung zum Pferd ist einzigartig tief, wenn du lernst loszulassen.',
			plus: ['Feinste Wahrnehmung für Pferdereaktionen, Losgelassenheit und Rückentätigkeit', 'Intuitive Sitzkorrekturen ohne bewusstes Nachdenken', 'Tiefe Verbindung zwischen Reiter und Pferd durch körperliche Feinfühligkeit', 'Erkennt Ungleichgewichte und Widerstände des Pferdes sehr früh'],
			minus: ['Neigung zu Muskelverkrampfungen bei Anspannung oder Frust', 'Überempfindlichkeit: Jede Unruhe des Pferdes wird körperlich gespürt und kann sich verstärken', 'Schwierigkeit, dem Körper zu vertrauen und nicht alles kontrollieren zu wollen']
		},
		A: {
			name: 'Atmungs-Typ', lower: 'Atmungs-Typ', short: 'Atmung',
			text: 'Bei dir ist die Verbindung zwischen Atem und Körperspannung besonders kurz und direkt. Wenn dein Atem fließt, fließt dein Reiten. Wenn er stockt, stockt das Pferd mit. Du regulierst dich, und damit dein Pferd, am wirksamsten über die Atmung. Das Ausatmen ist für dich der direkteste Weg zur Einwirkung, zur Losgelassenheit und zum Kontakt. Unter Druck hältst du unbewusst die Luft an oder atmest zu flach, und dein Pferd spürt das sofort. Deine größte Stärke ist gleichzeitig deine verwundbarste Stelle: Lerne, deinen Atem zu schützen.',
			plus: ['Direkte und schnelle Regulation von Spannung über die Atemführung', 'Übergänge und Hilfen im Atemrhythmus wirken weich und ohne Kraftaufwand', 'Starke beruhigende Wirkung auf das Pferd durch bewusstes Ausatmen', 'Natürlicher Zugang zu Entspannung und Losgelassenheit'],
			minus: ['Das Anhalten des Atems in Stressmomenten blockiert sofort den ganzen Körper', 'Pressatmung und Luftanhalten übertragen sich direkt auf das Pferd', 'Unter Wettkampfdruck ist es schwer, den Atem bewusst fließen zu lassen']
		}
	};

	var Q = [
		['Dein Pferd schreckt plötzlich auf. Was passiert bei dir als Allererstes?', {
			V: 'Mein Blick springt sofort zu dem, was das Pferd gesehen hat. Ich suche den Auslöser.',
			W: 'Ich spüre, dass der Schwerpunkt kippt. Mein Körper reagiert auf das Ungleichgewicht, bevor ich denke.',
			P: 'Ich fühle die Anspannung im Pferderücken, noch bevor es sich bewegt.',
			A: 'Ich merke, dass ich die Luft anhalte. Mein Atem stockt im selben Moment wie das Pferd.'
		}],
		['Dein Trainer erklärt eine neue Lektion, zum Beispiel Schulterherein. Wie kommst du am schnellsten rein?', {
			V: 'Ich brauche ein Bild davon: eine Demonstration, ein Video oder zumindest eine klare Vorstellung der Hufschlaglinie.',
			W: 'Ich will es einfach ausprobieren und mich über Gleichgewicht und Bewegung herantasten.',
			P: 'Ich fühle mich in die Hilfen hinein. Sobald ich spüre, was mein Körper machen soll, sitzt es.',
			A: 'Ich koppele die Hilfe an eine Ausatmung, und plötzlich macht es Klick.'
		}],
		['Was bringt dich im Sattel am meisten aus dem Konzept?', {
			V: 'Zu viel Ablenkung in der Reithalle. Neue Pferde, Zuschauer, flatternde Planen, und ich verliere sofort den Faden.',
			W: 'Wenn ich meinen Sitz verliere und anfange zu suchen. Ein taktunreiner Trab, ein unrunder Galopp, und ich verliere sofort den roten Faden.',
			P: 'Wenn ich mich verkrampfe und den Kontakt zum Pferd verliere. Dann wird alles hart und mühsam.',
			A: 'Wenn ich zu schnell atme oder die Luft anhalte. Das überträgt sich sofort, und das Pferd wird genauso unruhig wie ich.'
		}],
		['Stell dir deinen besten Ritt vor. Was hat ihn so besonders gemacht?', {
			V: 'Alles war klar und präzise. Ich hatte jede Linie, jeden Eckpunkt und jede Lektion bildscharf vor Augen.',
			W: 'Es war ein Fließen. Ich habe nicht geritten, ich bin mit dem Pferd mitgeschwungen wie auf einer Welle.',
			P: 'Ich war ganz im Körper. Das Pferd war mein verlängerter Körper, jede Hilfe kam aus der Verbindung.',
			A: 'Es war leicht und ruhig. Mein Atem hat mich getragen, das Pferd hat mitgeatmet. Kein Zwang, kein Druck.'
		}],
		['Dein Trainer sagt: „Das Pferd weicht über die Schulter aus.“ Was machst du als Erstes?', {
			V: 'Ich überprüfe meinen Blick: Schaue ich schief, gucke ich zu weit nach links?',
			W: 'Ich überprüfe mein Gleichgewicht: Sitze ich selbst schief, verlagere ich unbewusst?',
			P: 'Ich spüre in meine Sitzknochen: Liegt mein Gewicht gleichmäßig, oder drücke ich selbst mehr nach links?',
			A: 'Ich atme erst einmal tief durch. Oft reicht das schon, um die Verbindung wiederherzustellen.'
		}],
		['Turniertag. Du stehst vor dem Einreiten. Was passiert in deinem Körper?', {
			V: 'Mein Blick wird eng und unruhig. Ich fixiere Dinge, verliere den weichen Blick und sehe alles zu scharf.',
			W: 'Ich werde unruhig im Sitz. Ich suche Halt, klemme und drücke, obwohl ich das normalerweise gar nicht tue.',
			P: 'Ich verkrampfe: Die Schultern gehen hoch, der Kiefer presst, die Oberschenkel ziehen an. Der ganze Körper macht dicht.',
			A: 'Ich atme flach. Und je flacher mein Atem, desto angespannter werden Pferd und ich.'
		}],
		['Welchen Rat aus dem Training trägst du bis heute im Kopf mit dir?', {
			V: '„Richte deinen Blick auf den Punkt, zu dem du willst. Das Pferd folgt dem Blick!“',
			W: '„Sitz in die Bewegung hinein, nicht dagegen. Lass dich tragen!“',
			P: '„Werde weich in den Händen, dann wird auch das Pferd weich!“',
			A: '„Atme aus. Wenn du ausatmest, lässt auch das Pferd los!“'
		}],
		['Wie bereitest du deine Hilfen vor?', {
			V: 'Wenn ich klar auf den Punkt schaue, an dem ich halten oder wenden will. Das gibt Richtung.',
			W: 'Wenn ich mein Gleichgewicht kurz verändere, mich aufsetze und meinen Schwerpunkt bewusst setze.',
			P: 'Wenn die Einwirkung aus dem ganzen Körper kommt: Sitz, Schenkel und Zügel zusammen, gefühlt aus der Körpermitte.',
			A: 'Wenn ich gleichzeitig ausatme und die Hilfe gebe. Das ist mein verlässlichster Hilfenrhythmus.'
		}],
		['Dein Galopp ist heute unrhythmisch. Was hilft dir, schnell neu zu starten?', {
			V: 'Ich suche mir einen neuen Blickpunkt geradeaus, richte meinen Blick auf die lange Seite und beginne neu.',
			W: 'Ich hole den Trab zurück, reite eine kleine Volte, stabilisiere meinen Sitz und beginne den Galopp aus einem sicheren Gleichgewicht.',
			P: 'Ich löse bewusst die Spannung an einer Körperstelle, meistens an den Schultern oder der Hand, und alles gibt nach.',
			A: 'Ich atme laut hörbar aus. Der Neustart kommt dann ganz automatisch.'
		}],
		['Wie beschreibst du anderen, wenn der Kontakt zum Pferd wirklich stimmt?', {
			V: '„Alles ist klar, und ich spüre mein losgelassenes Pferd.“',
			W: '„Wir schwingen zusammen. Ich sitze nicht auf dem Pferd, ich sitze im Pferd.“',
			P: '„Ich spüre jede Verlagerung, jedes Loslassen und jede kleine Antwort durch den Körper.“',
			A: '„Wir atmen im gleichen Rhythmus. Das Pferd und ich sind ein Team.“'
		}],
		['Welches Körpergefühl kennst du am besten, wenn ein Ritt schiefläuft?', {
			V: 'Mein Blick klebt am Pferdehals. Ich schaue nach unten, nach innen und verliere den Überblick vollständig.',
			W: 'Ich werde hohl im Rücken oder sacke zusammen. Ich verliere die Aufrichtung und damit den Sitz.',
			P: 'Eine innere Starre breitet sich aus. Der Körper wirkt wie eingefroren, nichts bewegt sich mehr frei.',
			A: 'Ich presse oder halte die Luft an. Das blockiert mich von innen, als würde jemand ein Ventil zudrehen.'
		}],
		['Was bringt dich in dein bestes Körpergefühl, bevor du aufsteigst?', {
			V: 'Ich stelle mir den Ritt als inneres Bild vor. Ich sehe die Figuren, die Wege und die Momente im Kopf durch.',
			W: 'Ich bewege mich erst selbst: Schultern locker schütteln, Hüfte kreisen, den Körper in Bewegung bringen.',
			P: 'Ich spüre kurz bewusst in meine Füße, meine Beine und meinen Rücken. Ich checke, wo ich bin.',
			A: 'Ich atme dreimal tief und bewusst durch, und dann bin ich da.'
		}]
	];

	var ORDER = ['V', 'W', 'P', 'A'];
	var root = document.getElementById('nrk-quiz');
	if (!root) { return; }

	var answers = [];
	var shuffled = Q.map(function (q) {
		var keys = ORDER.slice();
		for (var i = keys.length - 1; i > 0; i--) {
			var j = Math.floor(Math.random() * (i + 1));
			var t = keys[i]; keys[i] = keys[j]; keys[j] = t;
		}
		return keys;
	});
	var step = -1;

	function el(tag, cls, text) {
		var e = document.createElement(tag);
		if (cls) { e.className = cls; }
		if (text !== undefined) { e.textContent = text; }
		return e;
	}

	function focusTop() {
		var h = root.querySelector('h2,h3');
		if (h) { h.setAttribute('tabindex', '-1'); h.focus({ preventScroll: true }); }
		var top = root.getBoundingClientRect().top + window.pageYOffset - 110;
		if (window.pageYOffset > top) { window.scrollTo({ top: top, behavior: 'smooth' }); }
	}

	function renderStart() {
		root.innerHTML = '';
		var box = el('div', 'nrk-quiz-card nrk-quiz-intro');
		box.appendChild(el('h2', 'nrk-quiz-q', 'Bereit?'));
		box.appendChild(el('p', '', '12 Fragen, jeweils 4 Antworten. Wähl immer die Antwort, die dich am ehesten beschreibt, nicht die, von der du glaubst, du solltest sie haben. Am Ende siehst du sofort dein Ergebnis.'));
		box.appendChild(el('p', 'nrk-quiz-small', 'Kostenlos und ohne Anmeldung. Deine Antworten bleiben in deinem Browser und werden nicht gespeichert.'));
		var b = el('button', 'wp-element-button nrk-quiz-go', 'Quiz starten');
		b.type = 'button';
		b.addEventListener('click', function () { step = 0; render(); });
		box.appendChild(b);
		root.appendChild(box);
	}

	function renderQuestion() {
		root.innerHTML = '';
		var q = Q[step];
		var box = el('div', 'nrk-quiz-card');
		var prog = el('div', 'nrk-quiz-progress');
		prog.setAttribute('role', 'progressbar');
		prog.setAttribute('aria-valuemin', '1');
		prog.setAttribute('aria-valuemax', String(Q.length));
		prog.setAttribute('aria-valuenow', String(step + 1));
		var bar = el('span');
		bar.style.width = ((step + 1) / Q.length * 100) + '%';
		prog.appendChild(bar);
		box.appendChild(el('p', 'nrk-quiz-count', 'Frage ' + (step + 1) + ' von ' + Q.length));
		box.appendChild(prog);
		box.appendChild(el('h2', 'nrk-quiz-q', q[0]));
		var list = el('div', 'nrk-quiz-answers');
		list.setAttribute('role', 'group');
		shuffled[step].forEach(function (k) {
			var a = el('button', 'nrk-quiz-answer' + (answers[step] === k ? ' is-picked' : ''), q[1][k]);
			a.type = 'button';
			a.addEventListener('click', function () {
				answers[step] = k;
				a.classList.add('is-picked');
				setTimeout(function () { step++; render(); }, 180);
			});
			list.appendChild(a);
		});
		box.appendChild(list);
		if (step > 0) {
			var back = el('button', 'nrk-quiz-back', '← Zurück');
			back.type = 'button';
			back.addEventListener('click', function () { step--; render(); });
			box.appendChild(back);
		}
		root.appendChild(box);
	}

	function typeBlock(k, isMain) {
		var t = TYPES[k];
		var d = el('div', 'nrk-quiz-type nrk-t-' + k);
		d.appendChild(el(isMain ? 'h3' : 'h4', '', t.name));
		d.appendChild(el('p', '', t.text));
		var cols = el('div', 'nrk-quiz-cols');
		[['Stärken im Sattel', t.plus], ['Herausforderungen', t.minus]].forEach(function (c) {
			var w = el('div');
			w.appendChild(el('p', 'nrk-quiz-sub', c[0]));
			var ul = el('ul');
			c[1].forEach(function (s) { ul.appendChild(el('li', '', s)); });
			w.appendChild(ul);
			cols.appendChild(w);
		});
		d.appendChild(cols);
		return d;
	}

	function renderResult() {
		root.innerHTML = '';
		var count = { V: 0, W: 0, P: 0, A: 0 };
		answers.forEach(function (k) { count[k]++; });
		var sorted = ORDER.slice().sort(function (a, b) { return count[b] - count[a]; });
		var top = count[sorted[0]];
		var winners = sorted.filter(function (k) { return count[k] === top; });
		var rest = sorted.filter(function (k) { return count[k] < top && count[k] > 0; });
		var seconds = (winners.length === 1 && rest.length) ? rest.filter(function (k) { return count[k] === count[rest[0]]; }) : [];

		var box = el('div', 'nrk-quiz-card nrk-quiz-result');
		box.appendChild(el('p', 'nrk-quiz-count', 'Dein Ergebnis'));
		var label;
		if (winners.length === 1) {
			box.appendChild(el('h2', 'nrk-quiz-q', 'Du bist ein ' + TYPES[winners[0]].lower + '.'));
			label = TYPES[winners[0]].short + (seconds.length ? ' (Zweittyp: ' + seconds.map(function (k) { return TYPES[k].short; }).join(' und ') + ')' : '');
		} else {
			box.appendChild(el('h2', 'nrk-quiz-q', 'Du bist ein Mischtyp.'));
			box.appendChild(el('p', '', 'Bei dir liegen ' + (winners.length === 2 ? 'zwei' : winners.length === 3 ? 'drei' : 'alle vier') + ' Systeme gleichauf. Das ist gut: Du nutzt mehrere Wege, um dich im Sattel zu orientieren. Lies dir die Beschreibungen durch und schau, was dich am meisten anspricht.'));
			label = 'Mischtyp ' + winners.map(function (k) { return TYPES[k].short; }).join(' + ');
		}

		var bars = el('div', 'nrk-quiz-bars');
		sorted.forEach(function (k) {
			var row = el('div', 'nrk-quiz-bar nrk-t-' + k);
			row.appendChild(el('span', 'nrk-quiz-bar-name', TYPES[k].short));
			var track = el('span', 'nrk-quiz-bar-track');
			var fill = el('span', 'nrk-quiz-bar-fill');
			fill.style.width = (count[k] / Q.length * 100) + '%';
			track.appendChild(fill);
			row.appendChild(track);
			row.appendChild(el('span', 'nrk-quiz-bar-num', count[k] + ' / ' + Q.length));
			bars.appendChild(row);
		});
		box.appendChild(bars);

		winners.forEach(function (k) { box.appendChild(typeBlock(k, true)); });
		if (seconds.length) {
			var s = el('details', 'nrk-quiz-second');
			var names = seconds.map(function (k) { return TYPES[k].name; }).join(' und ');
			s.appendChild(el('summary', '', (seconds.length > 1 ? 'Deine Zweittypen: ' + names + ' (je ' : 'Dein Zweittyp: ' + names + ' (') + count[seconds[0]] + ' von ' + Q.length + ')'));
			seconds.forEach(function (k) { s.appendChild(typeBlock(k, false)); });
			box.appendChild(s);
		}

		var cta = el('div', 'nrk-quiz-cta');
		cta.appendChild(el('h3', '', 'Und jetzt?'));
		cta.appendChild(el('p', '', 'Willst du wissen, wie du mit deinem Typ im Sattel am schnellsten weiterkommst? Lass uns kurz telefonieren. Kostenlos, unverbindlich und ehrlich.'));
		var btns = el('div', 'nrk-quiz-btns');
		var call = el('a', 'wp-element-button', 'Kostenloses Infotelefonat');
		call.href = '/infotelefonat/?neuro-typ=' + encodeURIComponent(label);
		btns.appendChild(call);
		var pr = el('button', 'wp-element-button nrk-quiz-outline', 'Ergebnis drucken oder als PDF speichern');
		pr.type = 'button';
		pr.addEventListener('click', function () { Array.prototype.forEach.call(root.querySelectorAll('details'), function (d) { d.open = true; }); window.print(); });
		btns.appendChild(pr);
		cta.appendChild(btns);
		var links = el('p', 'nrk-quiz-small');
		var off = el('a', '', 'Zu meinen Angeboten');
		off.href = '/angebote/';
		var again = el('button', 'nrk-quiz-link', 'Quiz neu starten');
		again.type = 'button';
		again.addEventListener('click', function () { answers = []; step = 0; render(); });
		links.appendChild(off);
		links.appendChild(document.createTextNode(' · '));
		links.appendChild(again);
		cta.appendChild(links);
		box.appendChild(cta);

		box.appendChild(el('p', 'nrk-quiz-note', 'Hinweis: Dieses Quiz ist ein Orientierungsinstrument und kein diagnostischer Test. Dein Neuro-Typ kann sich je nach Pferd, Kondition und Situation leicht verschieben. Nutze das Ergebnis als Einladung zur Selbstbeobachtung, nicht als Schublade.'));
		root.appendChild(box);
	}

	function render() {
		if (step < 0) { renderStart(); return; }
		if (step >= Q.length) { renderResult(); } else { renderQuestion(); }
		focusTop();
	}

	renderStart();
}());
