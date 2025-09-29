// PageLoadTimer.js
export default class PageLoadTimer {
  constructor({ routeId = 'app' } = {}) {
    this.routeId = routeId;
    this.pendingCritical = new Set();

    // Mark very beginning (navigation start)
    performance.mark(`${this.routeId}:start`);
  }

  timedFetch(input, init = {}, { critical = false, label = '' } = {}) {
    const start = performance.now();
    const p = fetch(input, init);
    if (critical) this.pendingCritical.add(p);

    return p.finally(() => {
      performance.measure(`fetch:${label || input}`, { start, end: performance.now() });
      if (critical) this.pendingCritical.delete(p);
    });
  }

  markViewCommitted() {
    // Wait until next paint
    requestAnimationFrame(() => {
      performance.mark(`${this.routeId}:view`);
    });
  }

  async done() {
    // Wait for all critical fetches
    await Promise.allSettled([...this.pendingCritical]);
    performance.mark(`${this.routeId}:data`);

    const start = performance.getEntriesByName(`${this.routeId}:start`).at(-1)?.startTime ?? 0;
    const view  = performance.getEntriesByName(`${this.routeId}:view`).at(-1)?.startTime ?? 0;
    const data  = performance.getEntriesByName(`${this.routeId}:data`).at(-1)?.startTime ?? 0;
    const end   = Math.max(view, data);

    performance.measure(`${this.routeId}:ready`, { start, end });
    const m = performance.getEntriesByName(`${this.routeId}:ready`).at(-1);
    console.log(`✅ ${this.routeId} fully loaded in ${Math.round(m.duration)} ms`);
  }
}
