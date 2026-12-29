// Live search, column sorting and pagination for tables marked with data-enhance
document.querySelectorAll('table[data-enhance]').forEach(function (table) {
  var body = table.tBodies[0];
  var rows = Array.from(body.rows);
  var heads = Array.from(table.tHead.rows[0].cells);
  var wrap = table.parentNode;
  var page = 1, size = 5, sortCol = -1, dir = 1;

  var bar = document.createElement('div');
  bar.className = 'toolbar';
  bar.innerHTML = '<input type="search" placeholder="Live search..." aria-label="Search" style="flex:1;min-width:220px;">' +
    '<select aria-label="Rows per page" style="width:auto;"><option value="5">5 per page</option><option value="10">10 per page</option><option value="25">25 per page</option></select>';
  wrap.insertBefore(bar, table);

  var pager = document.createElement('div');
  pager.className = 'toolbar';
  pager.style.cssText = 'justify-content:space-between;align-items:center;border-bottom:0;';
  pager.innerHTML = '<span class="muted"></span><span><button type="button" class="btn">Previous</button> <button type="button" class="btn">Next</button></span>';
  wrap.appendChild(pager);

  var search = bar.querySelector('input');
  var info = pager.querySelector('span');
  var buttons = pager.querySelectorAll('button');

  // Search only the data columns, not the View/Edit/Delete buttons
  function text(row) {
    return Array.from(row.cells).filter(function (c, i) {
      return heads[i].textContent.trim().toLowerCase() !== 'actions';
    }).map(function (c) { return c.textContent; }).join(' ').toLowerCase();
  }

  // Tables with data-search-url ask PHP which rows match (no page reload)
  var url = table.getAttribute('data-search-url');
  var matches = null; // IDs returned by PHP, null means show all
  var latest = 0;

  function serverSearch() {
    var current = ++latest;
    fetch(url + '?q=' + encodeURIComponent(search.value.trim()))
      .then(function (res) {
        if (res.redirected) { window.location.href = res.url; return null; } // login expired
        if (!res.ok) throw new Error('Search failed');
        return res.json();
      })
      .then(function (ids) {
        if (ids === null || current !== latest) return;
        matches = new Set(ids.map(String));
        page = 1;
        render();
      })
      .catch(function () { if (current === latest) info.textContent = 'Search failed. Please try again.'; });
  }

  function render() {
    var term = search.value.trim().toLowerCase();
    var found = rows.filter(function (r) {
      if (url) return matches === null || matches.has(r.dataset.id);
      return text(r).indexOf(term) !== -1;
    });
    if (sortCol >= 0) {
      found.sort(function (a, b) {
        return dir * a.cells[sortCol].textContent.trim()
          .localeCompare(b.cells[sortCol].textContent.trim(), undefined, { numeric: true, sensitivity: 'base' });
      });
    }
    var pages = Math.max(1, Math.ceil(found.length / size));
    page = Math.min(page, pages);
    body.replaceChildren.apply(body, found.slice((page - 1) * size, page * size));
    info.textContent = found.length ? 'Page ' + page + ' of ' + pages + ' (' + found.length + ' records)' : 'No matching records';
    buttons[0].disabled = page === 1;
    buttons[1].disabled = page === pages;
  }

  heads.forEach(function (th, i) {
    var label = th.textContent.trim();
    if (label.toLowerCase() === 'actions') return;
    th.style.cursor = 'pointer';
    th.title = 'Click to sort';
    th.textContent = label + ' ↕';
    th.addEventListener('click', function () {
      dir = sortCol === i ? -dir : 1;
      sortCol = i;
      page = 1;
      heads.forEach(function (h) { h.textContent = h.textContent.replace(/[▲▼]$/, '↕'); });
      th.textContent = label + (dir === 1 ? ' ▲' : ' ▼');
      render();
    });
  });

  search.addEventListener('input', function () {
    if (url) { serverSearch(); return; }
    page = 1;
    render();
  });
  bar.querySelector('select').addEventListener('change', function (e) { size = Number(e.target.value); page = 1; render(); });
  buttons[0].addEventListener('click', function () { page--; render(); });
  buttons[1].addEventListener('click', function () { page++; render(); });
  render();
});
