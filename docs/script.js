/**
 * @type {HTMLSpanElement}
 */
const prev_span = document.getElementById('prev-span');

/**
 * @type {HTMLSpanElement}
 */
const back_span = document.getElementById('back-span');

/**
 * @type {HTMLSpanElement}
 */
const play_span = document.getElementById('play-span');

/**
 * @type {HTMLSpanElement}
 */
const forw_span = document.getElementById('forw-span');

/**
 * @type {HTMLSpanElement}
 */
const next_span = document.getElementById('next-span');

const audio_elem = new Audio();

const audio_list = Array.from(document.getElementsByClassName('audio-row')).map(row => {
	return {
		index: parseInt(row.querySelector('[data-colname="index"]').textContent),
		title: row.querySelector('[data-colname="title"]').textContent,
		source: row.querySelector('[data-colname="link"]').querySelector('a').href,
		duration: parseFloat(row.querySelector('[data-colname="duration"]').querySelector('time').dataset.duration),
	};
});

/**
 * @type {number}
 */
let audio_curr = 0;
audio_elem.src = audio_list[audio_curr].source;
console.log(`init: loading ${audio_elem.src}`);

play_span.addEventListener('click', () => {
	if (audio_elem.paused)
		audio_elem.play();
	else
		audio_elem.pause();
});

audio_elem.addEventListener('ended', () => {
	console.log('ended');
	// assuming that current time reached duration by playing; not by seeking
	if (audio_curr < audio_list.length - 1) {
		audio_curr++;
		audio_elem.src = audio_list[audio_curr].source;
		console.log(`ended: playing ${audio_elem.src}`);
		audio_elem.play();
	} else {
		audio_curr = 0;
		console.log('ended: finished');
	}
});

/**
 * @param {number} interval
 * @param {boolean} playing
 */
function audio_move(interval, playing) {
	let seek = audio_elem.currentTime + interval;
	console.log(`move [${playing}]: ${audio_elem.src} @ ${seek}`);
	if (interval >= 0) {
		while (seek >= audio_list[audio_curr].duration) {
			seek -= audio_list[audio_curr].duration;
			audio_curr++;
			if (audio_curr === audio_list.length) {
				audio_curr = 0;
				seek = 0;
				playing = false;
				audio_elem.src = audio_list[audio_curr].source;
				console.log(`move [${playing}]: finished`);
				break;
			}
			audio_elem.src = audio_list[audio_curr].source;
			console.log(`move [${playing}]: overflowed to ${audio_elem.src} @ ${seek}`);
		}
	} else {
		while (seek < 0) {
			if (audio_curr === 0) {
				seek = 0;
				console.log(`move [${playing}]: restart`);
				break;
			}
			audio_curr--;
			audio_elem.src = audio_list[audio_curr].source;
			seek += audio_list[audio_curr].duration;
			console.log(`move [${playing}]: underflowed to ${audio_elem.src} with ${seek}`);
		}
	}
	audio_elem.currentTime = seek;
	if (playing)
		audio_elem.play();
	else
		audio_elem.pause();
}

forw_span.addEventListener('click', () => {
	audio_move(5, !audio_elem.paused);
});

back_span.addEventListener('click', () => {
	audio_move(-5, !audio_elem.paused);
});

next_span.addEventListener('click', () => {
	let playing = !audio_elem.paused;
	audio_curr++;
	if (audio_curr === audio_list.length) {
		audio_curr = 0;
		playing = false;
	}
	audio_elem.src = audio_list[audio_curr].source;
	console.log(`next [${playing}]: ${audio_elem.src}`);
	if (playing)
		audio_elem.play();
	else
		audio_elem.pause();
});

prev_span.addEventListener('click', () => {
	const playing = !audio_elem.paused;
	if (audio_curr === 0) {
		audio_elem.currentTime = 0;
		console.log(`prev [${playing}]: restart`);
		return;
	}
	audio_curr--;
	audio_elem.src = audio_list[audio_curr].source;
	console.log(`prev [${playing}]: ${audio_elem.src}`);
	if (playing)
		audio_elem.play();
	else
		audio_elem.pause();
});
