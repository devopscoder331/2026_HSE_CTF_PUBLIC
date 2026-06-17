(function () {
  'use strict';

  var LOG_INJECT_INTERVAL_MS = 2800;
  var LOG_FEED_MAX_ROWS = 8;

  function fmtAgo(sec) {
    sec = Math.max(0, Math.floor(sec));
    if (sec < 60) return sec + 's ago';
    if (sec < 3600) return Math.floor(sec / 60) + 'm ago';
    if (sec < 86400) return Math.floor(sec / 3600) + 'h ago';
    return Math.floor(sec / 86400) + 'd ago';
  }

  function pad2(n) { return (n < 10 ? '0' : '') + n; }

  function nowTs() {
    const d = new Date();
    return pad2(d.getHours()) + ':' + pad2(d.getMinutes()) + ':' + pad2(d.getSeconds());
  }

  function statusPillClass(st) {
    if (['online', 'executing', 'running', 'completed', 'enabled'].indexOf(st) !== -1) return 'pill st-ok';
    if (['idle', 'queued', 'beta'].indexOf(st) !== -1) return 'pill st-warn';
    if (['offline', 'failed', 'disabled'].indexOf(st) !== -1) return 'pill st-bad';
    return 'pill st-muted';
  }

  function escapeHtml(s) {
    const d = document.createElement('div');
    d.textContent = s;
    return d.innerHTML;
  }

  function readBoot(id) {
    const el = document.getElementById(id);
    if (!el || !el.textContent.trim()) return null;
    try {
      return JSON.parse(el.textContent);
    } catch (e) {
      return null;
    }
  }

  /**
   * Тот же live-фид, что в Dashboard → Recent activity:
   * одни и те же шаблоны, интервал и max строк.
   */
  function initLiveLogFeed(feed, templates, options) {
    if (!feed || !templates || !templates.length) return;

    const maxRows = (options && options.maxRows) || LOG_FEED_MAX_ROWS;
    const intervalMs = (options && options.intervalMs) || LOG_INJECT_INTERVAL_MS;

    function injectLogRow() {
      const sample = templates[Math.floor(Math.random() * templates.length)];
      const li = document.createElement('li');
      li.className = 'log-row log-' + sample.lvl + ' log-row--fresh';
      li.innerHTML =
        '<span class="log-ts">' + nowTs() + '</span>' +
        '<span class="log-lvl">' + String(sample.lvl).toUpperCase() + '</span>' +
        '<span class="log-msg">' + escapeHtml(sample.msg) + '</span>';
      feed.insertBefore(li, feed.firstChild);
      while (feed.children.length > maxRows) {
        feed.removeChild(feed.lastChild);
      }
      requestAnimationFrame(function () {
        li.classList.remove('log-row--fresh');
      });
    }

    injectLogRow();
    setInterval(injectLogRow, intervalMs);
  }

  function initDashboard(data) {
    const grid = document.querySelector('[data-c2-dashboard-stats]');
    const feed = document.getElementById('c2-live-log-feed');
    if (!grid || !feed || !data.stats || !data.logs) return;

    const base = data.stats;
    let t = 0;

    const els = {};
    grid.querySelectorAll('[data-stat]').forEach(function (node) {
      els[node.getAttribute('data-stat')] = node;
    });

    function tickStats() {
      t += 1;
      const wobble = Math.sin(t / 4) * 42 + (Math.random() - 0.5) * 28;
      let online = Math.round(base.online + wobble);
      online = Math.max(Math.round(base.total * 0.45), Math.min(Math.round(base.total * 0.72), online));
      const idle = Math.round(base.idle + (Math.random() - 0.5) * 120);
      const offline = Math.max(800, base.total - online - idle);

      if (els.total) els.total.textContent = base.total.toLocaleString('en-US');
      if (els.online) els.online.textContent = online.toLocaleString('en-US');
      if (els.idle) els.idle.textContent = idle.toLocaleString('en-US');
      if (els.offline) els.offline.textContent = offline.toLocaleString('en-US');

      if (els.onlinePct) {
        els.onlinePct.textContent = Math.round((online / base.total) * 100) + '% of fleet';
      }
      if (els.idlePct) {
        els.idlePct.textContent = Math.round((idle / base.total) * 100) + '%';
      }
      if (els.trendUp) {
        const n = 18 + Math.floor(Math.random() * 18);
        els.trendUp.textContent = '+' + n + ' / 24h';
      }
      if (els.trendDown) {
        const n = 25 + Math.floor(Math.random() * 25);
        els.trendDown.textContent = '-' + n + ' / 24h';
      }

      const cpu = Math.max(18, Math.min(72, Math.round(base.cpu_avg + (Math.random() - 0.5) * 8)));
      const mem = Math.max(40, Math.min(88, Math.round(base.mem_avg + (Math.random() - 0.5) * 6)));
      if (els.cpu) els.cpu.textContent = cpu + '%';
      if (els.memLine) els.memLine.textContent = 'mem ' + mem + '%';

      const tasks = Math.max(600, Math.round(base.tasks_24h + (Math.random() - 0.5) * 30));
      const err = Math.max(8, Math.round(base.errors_24h + (Math.random() - 0.5) * 6));
      if (els.tasks) els.tasks.textContent = tasks.toLocaleString('en-US');
      if (els.errors) els.errors.textContent = err + ' errors';
    }

    tickStats();
    setInterval(tickStats, 2200);
    initLiveLogFeed(feed, data.logs, { maxRows: LOG_FEED_MAX_ROWS, intervalMs: LOG_INJECT_INTERVAL_MS });
  }

  function initBots(data) {
    const tbody = document.querySelector('[data-c2-bots-tbody]');
    if (!tbody || !data.bots) return;

    const state = data.bots.map(function (b) {
      return {
        lastSeen: b.last_seen_s != null ? b.last_seen_s : 0,
        status: b.status,
      };
    });

    const rows = tbody.querySelectorAll('tr');
    if (rows.length !== state.length) return;

    function tick() {
      rows.forEach(function (row, i) {
        const st = state[i];
        if (!st) return;

        if (Math.random() < 0.07) {
          const prev = st.status;
          if (st.status === 'online' && Math.random() < 0.5) st.status = 'idle';
          else if (st.status === 'idle' && Math.random() < 0.55) st.status = 'online';
          else if (st.status === 'offline' && Math.random() < 0.12) st.status = 'online';
          else if (st.status === 'executing' && Math.random() < 0.25) st.status = 'online';

          if (prev !== st.status && st.status === 'online') {
            st.lastSeen = Math.floor(Math.random() * 12);
          }
        }

        if (st.status === 'online' || st.status === 'executing') {
          st.lastSeen = Math.max(0, st.lastSeen - (1 + Math.floor(Math.random() * 4)));
        } else if (st.status === 'idle') {
          st.lastSeen += 2 + Math.floor(Math.random() * 4);
        } else {
          st.lastSeen += 8 + Math.floor(Math.random() * 12);
        }

        const seenTd = row.querySelector('[data-c2-last-seen]');
        if (seenTd) seenTd.textContent = fmtAgo(st.lastSeen);

        const pill = row.querySelector('[data-c2-bot-status]');
        if (pill) {
          pill.textContent = st.status;
          pill.className = statusPillClass(st.status);
        }
      });
    }

    tick();
    setInterval(tick, 1100);
  }

  function initTasks(data) {
    const tbody = document.querySelector('[data-c2-tasks-tbody]');
    if (!tbody || !data.tasks) return;

    const rows = tbody.querySelectorAll('tr');
    const prog = data.tasks.map(function (t, i) {
      const p = t.progress != null ? parseInt(String(t.progress), 10) : 0;
      const live =
        (t.status === 'running' && p < 100) ||
        (t.status === 'queued' && p < 100);
      return { value: Math.min(Math.max(p, 0), 99), live: live, row: rows[i] };
    });

    function tick() {
      prog.forEach(function (item) {
        if (!item.row || !item.live) return;
        if (item.value >= 100) {
          item.live = false;
          return;
        }
        item.value = Math.min(
          100,
          item.value + (Math.random() < 0.28 ? 0 : 1 + Math.floor(Math.random() * 5))
        );
        const bar = item.row.querySelector('.bar-fill');
        const label = item.row.querySelector('[data-c2-task-pct]');
        if (bar) bar.style.width = item.value + '%';
        if (label) label.textContent = item.value + '%';
      });
    }

    tick();
    setInterval(tick, 1500);
  }

  var d = readBoot('c2-dashboard-boot');
  if (d) initDashboard(d);
  var b = readBoot('c2-bots-boot');
  if (b) initBots(b);
  var tk = readBoot('c2-tasks-boot');
  if (tk) initTasks(tk);

  var lb = readBoot('c2-logs-boot');
  if (lb && lb.logs) {
    var logFeed = document.getElementById('c2-full-log-feed');
    if (logFeed) {
      initLiveLogFeed(logFeed, lb.logs, { maxRows: LOG_FEED_MAX_ROWS, intervalMs: LOG_INJECT_INTERVAL_MS });
    }
  }
})();
