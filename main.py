import html
import math
import os

"""
python3 -m venv .venv
source .venv/bin/activate
pip install eyeD3
"""

import eyed3

import config

column_list = [
	'index',
	'title',
	'pages',
	'link',
	'filesize',
	'duration',
]

column_title_dict = {
	'index': 'α/α',
	'title': 'τίτλος',
	'pages': 'σελίδες',
	'link': 'σύνδεσμος',
	'filesize': 'μέγεθος',
	'duration': 'διάρκεια',
}

def get_human_duration(time_secs: float) -> str:
	seconds = math.floor(time_secs)
	minutes, seconds = divmod(seconds, 60)
	return '{:d}:{:02d}'.format(minutes, seconds)

def get_human_filesize(size_bytes: int) -> str:
	return '{:.2f} MiB'.format(size_bytes / (1024 * 1024))

def get_link(file_name: str) -> str:
	return '<a href="{:s}" target="_blank">{:s}</a>'.format(os.path.join(config.url, file_name), file_name)

def get_column_content(column: str, file: eyed3.core.AudioFile) -> str:
	if column == 'index':
		index = file.tag.track_num.count
		return '{:d}'.format(index) if type(index) is int else ''
	if column == 'title':
		title = file.tag.title
		return html.escape(title) if type(title) is str else ''
	if column == 'pages':
		# check first comment
		if len(file.tag.comments) > 0:
				comment = file.tag.comments[0].text
				return html.escape(comment) if type(comment) is str else ''
		return ''
	if column == 'link':
		return get_link(os.path.basename(file.path))
	if column == 'filesize':
		return get_human_filesize(file.info.size_bytes)
	if column == 'duration':
		return '<time data-duration="{:.2f}">{:s}</time>'.format(file.info.time_secs, get_human_duration(file.info.time_secs))
	return ''

r =  '<!doctype html>\n'
r += '<html lang="el">\n'

r += '<head>\n'
r += '<meta charset="utf-8">\n'
r += '<meta name="viewport" content="width=device-width, initial-scale=1">\n'
r += '<meta name="author" content="constracti">\n'
r += '<meta name="theme-color" content="Khaki">\n'
r += '<title>Ελληνική Εποποιία 1940-1941</title>\n'
r += '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css">\n'
r += '<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.2/font/bootstrap-icons.min.css">\n'
r += '<link rel="stylesheet" href="style.css">\n'
r += '<link rel="icon" href="cover.jpg">\n'
r += '</head>\n'

r += '<body class="container d-flex flex-column align-items-center p-2">\n'
r += '<h1 class="m-2 text-center">Ελληνική Εποποιία 1940-1941</h1>\n'
r += '<p class="m-2 text-center"><i>Άγγελος Τερζάκης</i></p>\n'
r += '<p class="m-2 text-center">Διαβάζει ο Θάνος Αθανασόπουλος για το νυχτερινό ραδιόφωνο της <a href="https://www.peradio.com/" target="_blank">Πειραϊκής Εκκλησίας</a>.</p>\n'
r += '<div class="d-flex flex-row">\n'
r += '<span id="prev-span" class="audio-btn m-2 bi bi-skip-start-btn"></span>\n'
r += '<span id="back-span" class="audio-btn m-2 bi bi-rewind-btn"></span>\n'
r += '<span id="play-span" class="audio-btn m-2 bi bi-play-btn"></span>\n'
r += '<span id="forw-span" class="audio-btn m-2 bi bi-fast-forward-btn"></span>\n'
r += '<span id="next-span" class="audio-btn m-2 bi bi-skip-end-btn"></span>\n'
r += '</div>\n'
r += '<div class="m-2">\n'
r += '<table>\n'
r += '<thead>\n'
r += '<tr>\n'

for column in column_list:
	title = column_title_dict[column]
	r += '<th data-colname="{:s}">{:s}</th>\n'.format(column, title)
r += '</tr>\n'
r += '</thead>\n'
r += '<tbody>\n'

for name in sorted(os.listdir(config.dir)):
	r += '<tr class="audio-row">\n'
	path = os.path.join(config.dir, name)
	file = eyed3.load(path)
	for column in column_list:
		title = column_title_dict[column]
		r += '<td data-colname="{:s}" data-coltitle="{:s}">{:s}</td>\n'.format(column, title, get_column_content(column, file))
	r += '</tr>\n'

r += '</tbody>\n'
r += '</table>\n'
r += '</div>\n'
r += '<script src="script.js"></script>\n'
r += '</body>\n'

r += '</html>\n'

with open('docs/index.html', 'w') as f:
	f.write(r)
