<p>Метки, которые каждую секунду показывают, сколько времени прошло с момента <code>data-start-time</code> (unix-время, секунды).</p>

<p class="d-flex flex-wrap gap-2">
    <span class="badge rounded-pill text-bg-secondary simple-timer" data-start-time="<?= time() ?>">
        <i class="bi bi-hourglass-split"></i> <span class="simple-timer-value">0:00</span>
    </span>
    <span class="badge rounded-pill text-bg-secondary simple-timer" data-start-time="<?= time() - 3595 ?>">
        <i class="bi bi-hourglass-split"></i> <span class="simple-timer-value">59:55</span>
    </span>
</p>

<script>
    $(() => {
        // Часы посетителя могут спешить или отставать - считаем от времени сервера
        const serverOffsetMs = <?= time() ?> * 1000 - Date.now();
        const pad = n => String(n).padStart(2, '0');
        const format = seconds => {
            const h = Math.floor(seconds / 3600);
            const m = Math.floor(seconds % 3600 / 60);
            const s = seconds % 60;
            return h ? `${h}:${pad(m)}:${pad(s)}` : `${m}:${pad(s)}`;
        };
        const tick = () => {
            const now = Math.floor((Date.now() + serverOffsetMs) / 1000);
            $('.simple-timer').each(function () { // Обычная функция, а не стрелочная: нужен this - текущая метка
                const passed = Math.max(0, now - Number($(this).data('start-time')));
                $(this).find('.simple-timer-value').text(format(passed));
            });
        };

        tick();
        setInterval(tick, 1000);
    });
</script>
