function parsePercent(v) {
  var n = parseFloat(String(v == null ? '0' : v).replace(',', '.'));
  return isNaN(n) ? 0 : n;
}

function sectorPathD(percent, cx, cy, r) {
  var p = Math.max(0.0001, Math.min(99.9999, percent));
  var start = -Math.PI / 2;
  var end = start + (p / 100) * Math.PI * 2;
  var x1 = cx + r * Math.cos(start);
  var y1 = cy + r * Math.sin(start);
  var x2 = cx + r * Math.cos(end);
  var y2 = cy + r * Math.sin(end);
  var largeArc = p > 50 ? 1 : 0;
  return 'M ' + cx + ' ' + cy + ' L ' + x1.toFixed(2) + ' ' + y1.toFixed(2) + ' A ' + r.toFixed(2) + ' ' + r.toFixed(2) + ' 0 ' + largeArc + ' 1 ' + x2.toFixed(2) + ' ' + y2.toFixed(2) + ' Z';
}

function buildSectorChart(percent, label, size) {
  var p = Math.max(0, Math.min(100, parsePercent(percent)));
  var cx = 100, cy = 100;
  var rOuter = 84;     
  var cornerR = 8;
  var uid = 'gradChart' + Math.random().toString(36).slice(2, 8);

  var rings =
    '<circle cx="100" cy="100" r="76" fill="none" stroke="var(--ring-grey)"   stroke-width="9" />' +
    '<circle cx="100" cy="100" r="56" fill="none" stroke="var(--ring-green)"  stroke-width="9" />' +
    '<circle cx="100" cy="100" r="36" fill="none" stroke="var(--ring-purple)" stroke-width="9" />';

  var sectorHtml = '';
  if (p <= 0) {
    sectorHtml = '';
  } else if (p >= 100) {
    sectorHtml = '<circle cx="' + cx + '" cy="' + cy + '" r="' + rOuter + '" fill="url(#' + uid + ')" />';
  } else {
    var rArc = rOuter - cornerR;
    sectorHtml =
      '<path class="chart-sector" ' +
      'data-target-p="' + p + '" ' +
      'data-cx="' + cx + '" data-cy="' + cy + '" ' +
      'data-r="' + rArc + '" ' +
      'd="' + sectorPathD(p, cx, cy, rArc) + '" ' +
      'fill="url(#' + uid + ')" ' +
      'stroke="url(#' + uid + ')" ' +
      'stroke-width="' + (cornerR * 2) + '" ' +
      'stroke-linejoin="round" />';
  }

  return (
    '<div class="chart-box chart-box-' + size + '">' +
      '<svg class="chart-svg" viewBox="0 0 200 200" aria-hidden="true">' +
        '<defs>' +
          '<linearGradient id="' + uid + '" gradientUnits="userSpaceOnUse" ' + 'x1="20" y1="20" x2="180" y2="180">' +
            '<stop offset="0%" stop-color="#7c83f7" />' +
            '<stop offset="100%" stop-color="#5ec2f7" />' +
          '</linearGradient>' +
        '</defs>' +
        rings +
        sectorHtml +
      '</svg>' +
      '<div class="percent-overlay">' + Math.round(p) + '%</div>' +
      '<div class="chart-label-pill">' + label + '</div>' +
    '</div>'
  );
}

function animateSectorPath(el) {
  var targetP = Number(el.dataset.targetP) || 0;
  var cx = Number(el.dataset.cx) || 100;
  var cy = Number(el.dataset.cy) || 100;
  var r  = Number(el.dataset.r)  || 76;

  var start = performance.now();
  var dur = 1000;

  function frame(now) {
    var t = Math.min(1, (now - start) / dur);
    var e = 1 - Math.pow(1 - t, 3);
    el.setAttribute('d', sectorPathD(targetP * e, cx, cy, r));
    if (t < 1) requestAnimationFrame(frame);
  }

  requestAnimationFrame(frame);
}

function renderAnalyticsCharts() {
  var container = document.getElementById('analytics-charts');
  if (!container) return;
  
  overallPercent = parsePercent(container.dataset.overall);
  activeCount = parsePercent(container.dataset.active);
  doneCount = parsePercent(container.dataset.done);

  var total = activeCount + doneCount;
  var activePct = total ? Math.round((activeCount / total) * 100) : 0;
  var donePct   = total ? Math.round((doneCount   / total) * 100) : 0;

  container.innerHTML =
    buildSectorChart(overallPercent, 'Общий прогресс', 'large') +
    buildSectorChart(activePct, 'Активные · ' + activeCount, 'small') +
    buildSectorChart(donePct, 'Завершённые · ' + doneCount, 'small');

  container.querySelectorAll('.chart-sector[data-target-p]').forEach(animateSectorPath);
}

renderAnalyticsCharts();
