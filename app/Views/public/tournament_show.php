<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="hero">
    <h1><?= esc($tournament['name']) ?></h1>
    <p class="muted"><?= esc($tournament['game_name']) ?> · <?= esc($tournament['competition_type'] === 'team' ? 'ประเภททีม' : 'ประเภทเดี่ยว') ?> · <?= esc($tournament['division'] ?? '-') ?></p>
</section>
<section class="panel">
    <h4>เกณฑ์การรับสมัคร</h4><p><?= nl2br(esc($tournament['application_criteria'] ?? '-')) ?></p>
    <h4>กฏกติกาและรูปแบบการแข่งขัน</h4><p><?= nl2br(esc(($tournament['rules'] ?? '-') . "\n" . ($tournament['format'] ?? ''))) ?></p>
    <h4>สถานที่การแข่งขัน</h4><p><?= esc($tournament['venue'] ?? '-') ?></p>

    <?php if (($tournament['status'] ?? '') === 'open'): ?>
        <div style="text-align: center; margin-top: 30px;">
            <a href="<?= site_url('member/tournaments/register/' . $tournament['Tournament_id']) ?>" class="btn-main" style="font-size: 1.1rem; padding: 12px 30px;">สมัครเข้าร่วมการแข่งขัน</a>
        </div>
    <?php endif; ?>
</section>
<?= $this->endSection() ?>
