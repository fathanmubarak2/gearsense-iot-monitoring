<script>
  /**
   * Helper bersama untuk memformat, merender status otomatis, dan mereset Waktu Pengujian per Sensor.
   */
  window.formatSensorTestDuration = function(totalSecs) {
    const s = Math.max(0, Math.floor(Number(totalSecs) || 0));
    const h = Math.floor(s / 3600);
    const m = Math.floor((s % 3600) / 60);
    const sec = s % 60;
    return String(h).padStart(2, '0') + 'j : ' + String(m).padStart(2, '0') + 'm : ' + String(sec).padStart(2, '0') + 'd';
  };

  window.getSensorTimerStatusMeta = function(timer) {
    const running = !!(timer && timer.is_running);
    const elapsed = parseInt((timer && timer.elapsed_seconds) || 0, 10) || 0;
    if (running) {
      return {
        label: 'BERJALAN',
        bg: '#dcfce7',
        color: '#166534',
        textColor: '#047857'
      };
    }
    if (elapsed > 0) {
      return {
        label: 'TERHENTI',
        bg: '#fee2e2',
        color: '#991b1b',
        textColor: '#334155'
      };
    }
    return {
      label: 'STANDBY',
      bg: '#f1f5f9',
      color: '#64748b',
      textColor: '#64748b'
    };
  };

  window.postSensorTimerAction = async function(nodeCode, action) {
    const res = await fetch('/sensor-timer/action', {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'Accept': 'application/json',
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
      },
      body: JSON.stringify({ node_code: nodeCode, action: action })
    });
    if (!res.ok) return null;
    const data = await res.json();
    return (data && data.success && data.timer) ? data.timer : null;
  };
</script>
