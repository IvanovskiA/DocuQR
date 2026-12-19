const tokens = () => {
  const cs = getComputedStyle(document.documentElement);
  return {
    text: cs.getPropertyValue('--text').trim(),
    textMuted: cs.getPropertyValue('--text-muted').trim(),
    borderLight: cs.getPropertyValue('--border-color-light').trim(),
    bgSurface: cs.getPropertyValue('--bg-surface').trim(),
    empty: cs.getPropertyValue('--border-color').trim() || '#e6e7eb',
  };
};

const fontFamily = "'Inter', -apple-system, BlinkMacSystemFont, sans-serif";

function resolveColor(color) {
  if (!color) {
    return tokens().empty;
  }
  if (color.startsWith('var(')) {
    const name = color.slice(4, -1).trim();
    return getComputedStyle(document.documentElement).getPropertyValue(name).trim() || color;
  }
  return color;
}

function renderDonut(echarts, el) {
  const t = tokens();
  const segments = JSON.parse(el.dataset.donut || '[]');
  const total = segments.reduce((sum, segment) => sum + Number(segment.value || 0), 0);
  const data = total > 0
    ? segments.map((segment) => ({
        name: segment.name,
        value: Number(segment.value || 0),
        itemStyle: {
          color: resolveColor(segment.color),
          borderColor: t.bgSurface,
          borderWidth: 2,
        },
      }))
    : [{
        name: '',
        value: 1,
        itemStyle: { color: t.empty, borderColor: t.bgSurface, borderWidth: 2 },
        tooltip: { show: false },
      }];

  const chart = echarts.init(el);
  chart.setOption({
    textStyle: { fontFamily, color: t.textMuted },
    tooltip: {
      show: total > 0,
      trigger: 'item',
      formatter: '{b}: {d}%',
      backgroundColor: t.bgSurface,
      borderColor: t.borderLight,
      borderWidth: 1,
      padding: [8, 10],
      textStyle: { color: t.text, fontSize: 12, fontFamily },
    },
    legend: { show: false },
    series: [{
      type: 'pie',
      radius: ['62%', '88%'],
      center: ['50%', '50%'],
      avoidLabelOverlap: false,
      silent: total === 0,
      label: { show: false },
      labelLine: { show: false },
      data,
    }],
  });
  return chart;
}

async function initDonuts() {
  const elements = document.querySelectorAll('.docuqr-donut');
  if (!elements.length) {
    return;
  }

  const [echartsCore, charts, components, renderers] = await Promise.all([
    import('/assets/gentelella/js/vendor-echarts-DZwXDdAh.js').then((mod) => mod.n),
    import('/assets/gentelella/js/vendor-echarts-DZwXDdAh.js').then((mod) => mod.i),
    import('/assets/gentelella/js/vendor-echarts-DZwXDdAh.js').then((mod) => mod.r),
    import('/assets/gentelella/js/vendor-echarts-DZwXDdAh.js').then((mod) => mod.t),
  ]);

  echartsCore.use([
    charts.PieChart,
    components.TooltipComponent,
    renderers.CanvasRenderer,
  ]);

  const mounted = [];

  const buildAll = () => {
    mounted.splice(0).forEach((item) => item.chart.dispose());
    elements.forEach((el) => {
      mounted.push({ el, chart: renderDonut(echartsCore, el) });
    });
  };

  buildAll();

  let timer;
  window.addEventListener('resize', () => {
    clearTimeout(timer);
    timer = setTimeout(() => mounted.forEach((item) => item.chart.resize()), 120);
  });

  const rebuild = () => buildAll();
  const themeObserver = new MutationObserver((records) => {
    if (records.some((record) => record.attributeName === 'data-theme')) {
      rebuild();
    }
  });
  themeObserver.observe(document.documentElement, { attributes: true, attributeFilter: ['data-theme'] });
}

initDonuts();
