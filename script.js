
const $ = id => document.getElementById(id);
let movies = [];
let requestNumber = 0;

function element(tag, text, className) {
  const node = document.createElement(tag);
  if (text !== undefined) node.textContent = text;
  if (className) node.className = className;
  return node;
}

async function getJSON(url) {
  const response = await fetch(url, { cache: 'no-store' });
  if (!response.ok) throw new Error(`Server returned ${response.status}`);
  return response.json();
}

async function loadMovies() {
  try {
    movies = await getJSON('get_movies.php');
    if (!Array.isArray(movies)) throw new Error('Unexpected movie data');

    for (const genre of [...new Set(movies.map(movie => movie.genre))].sort()) {
      const option = element('option', genre);
      option.value = genre;
      $('genre').append(option);
    }

    renderMovies();
  } catch (error) {
    $('status').textContent =
      'Could not load movies. Check Apache, MySQL and the database. ' + error.message;
  }
}

function renderMovies() {
  const search = $('search').value.trim().toLowerCase();
  const genre = $('genre').value;

  const filtered = movies.filter(movie =>
    movie.title.toLowerCase().includes(search) &&
    (!genre || movie.genre === genre)
  );

  $('movies').replaceChildren();
  $('count').textContent = `${filtered.length} of ${movies.length} movies`;
  $('status').textContent = filtered.length ? '' : 'No matching movies.';

  for (const movie of filtered) {
    const card = element('article', undefined, 'movie');
    const poster = element('div', '🎬', 'poster');

    if (movie.poster_url) {
      const img = element('img');
      img.alt = '';
      img.loading = 'lazy';

      img.addEventListener('error', () => img.remove());

      try {
        const imagePath = movie.poster_url.replace(/^\/+/, '');
        const url = new URL(imagePath, window.location.origin + '/');

        img.src = url.href;
        poster.append(img);

      } catch (error) {
        console.log('Image loading error:', movie.poster_url);
      }
    } // القوس الناقص كان هنا

    const body = element('div', undefined, 'body');
    const button = element('button', 'View details');

    button.addEventListener('click', () => showDetails(movie.movie_id));

    body.append(
      element('h3', movie.title),
      element('p', `${movie.release_year} · ${movie.genre} · ${movie.duration} min`),
      button
    );

    card.append(poster, body);
    $('movies').append(card);
  }
}

async function showDetails(id) {
  const current = ++requestNumber;

  $('detailContent').textContent = 'Loading details…';

  if (!$('details').open) $('details').showModal();

  try {
    const movie = await getJSON(`get_movie.php?id=${encodeURIComponent(id)}`);

    if (current !== requestNumber) return;

    const list = element('dl');

    for (const [label, value] of Object.entries({
      Year: movie.release_year,
      Genre: movie.genre,
      Duration: `${movie.duration} min`,
      Director: movie.director,
      Language: movie.language
    })) {
      list.append(element('dt', label), element('dd', value));
    }

    $('detailContent').replaceChildren(
      element('h2', movie.title),
      list,
      element('h3', 'Synopsis'),
      element('p', movie.description)
    );

  } catch (error) {
    if (current === requestNumber) {
      $('detailContent').textContent =
        'Could not load details. ' + error.message;
    }
  }
}

$('search').addEventListener('input', renderMovies);
$('genre').addEventListener('change', renderMovies);
$('close').addEventListener('click', () => $('details').close());
$('details').addEventListener('close', () => requestNumber++);

loadMovies();
