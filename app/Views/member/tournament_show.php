<?= $this->extend('layouts/member') ?>
<?= $this->section('content') ?>
<div class="member-card">
    <div class="d-flex justify-content-between align-items-start mb-3">
        <div>
            <div class="member-label">Tournament Detail</div>
            <h3><?= esc($tournament['name']) ?></h3>
            <p class="text-muted mb-0"><?= esc($tournament['game_name']) ?> · <?= esc($tournament['competition_type'] === 'team' ? 'ทีม' : 'เดี่ยว') ?> · <?= esc($tournament['division'] ?: '-') ?></p>
        </div>
        <?php 
            $statusText = $tournament['status'];
            if ($statusText === 'open') $statusText = 'เปิดรับสมัคร';
            elseif ($statusText === 'closed') $statusText = 'ปิดรับสมัคร';
            elseif ($statusText === 'draft') $statusText = 'ร่าง';
        ?>
        <span class="status-pill <?= esc($tournament['status']) ?>"><?= esc($statusText) ?></span>
    </div>
    <div class="row">
        <div class="col-md-3">
            <div class="member-label">จำนวนผู้เล่น</div>
            <strong>ตัวจริง <?= esc($tournament['competition_type'] === 'solo' ? 1 : ($tournament['active_players'] ?? 1)) ?> คน<br>สำรองไม่เกิน <?= esc($tournament['competition_type'] === 'solo' ? 0 : ($tournament['substitute_players'] ?? 0)) ?> คน</strong>
        </div>
        <div class="col-md-3"><div class="member-label">เปิดรับสมัคร</div><strong><?= esc($tournament['registration_open_at'] ?: '-') ?></strong></div>
        <div class="col-md-3"><div class="member-label">ปิดรับสมัคร</div><strong><?= esc($tournament['registration_close_at'] ?: '-') ?></strong></div>
        <div class="col-md-3"><div class="member-label">สถานที่</div><strong><?= esc($tournament['venue'] ?: '-') ?></strong></div>
    </div>
</div>

<div class="row">
    <div class="col-lg-4">
        <div class="member-card">
            <h5>เกณฑ์การรับสมัคร</h5>
            <p class="text-muted"><?= nl2br(esc($tournament['application_criteria'] ?: '-')) ?></p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="member-card">
            <h5>กฎกติกา</h5>
            <p class="text-muted"><?= nl2br(esc($tournament['rules'] ?: '-')) ?></p>
        </div>
    </div>
    <div class="col-lg-4">
        <div class="member-card">
            <h5>รูปแบบการแข่งขัน</h5>
            <p class="text-muted"><?= nl2br(esc($tournament['format'] ?: '-')) ?></p>
        </div>
    </div>
</div>

<?php if (!empty($registration)): ?>
<div class="member-card mt-3">
    <h5>สมาชิกทีมที่สมัครการแข่งขันนี้</h5>
    <p class="text-muted mb-3">สถานะการสมัคร: <span class="status-pill <?= esc($registration['status']) ?>"><?= esc([
        'pending'   => 'รอพิจารณา',
        'approved'  => 'อนุมัติแล้ว',
        'rejected'  => 'ปฏิเสธ',
        'withdrawn' => 'ถอนการสมัคร',
    ][$registration['status']] ?? $registration['status']) ?></span></p>

    <?php
        $actives    = array_filter($roster, fn($r) => $r['is_substitute'] == 0);
        $subs       = array_filter($roster, fn($r) => $r['is_substitute'] == 1);
        // ดึง manager & coach จาก row แรก (ทุก row เก็บค่าเดียวกัน)
        $firstRow   = $roster[0] ?? [];
        $manager    = $firstRow['manager'] ?? null;
        $coach      = $firstRow['coach'] ?? null;
    ?>

    <div class="row">
        <div class="col-md-6">
            <div class="member-label mb-2">นักกีฬาตัวจริง (<?= count($actives) ?> คน)</div>
            <?php if (empty($actives)): ?>
                <p class="text-muted">ยังไม่มีนักกีฬาตัวจริง</p>
            <?php else: ?>
            <ul class="list-unstyled">
                <?php foreach ($actives as $i => $r): ?>
                    <?php $a = $r['athlete']; ?>
                    <li class="mb-1">
                        <i class="fa fa-user text-primary me-1"></i>
                        <?= $a ? esc($a['username']) : '<em class="text-muted">ไม่พบข้อมูล</em>' ?>
                    </li>
                <?php endforeach ?>
            </ul>
            <?php endif ?>
        </div>

        <?php if (!empty($subs)): ?>
        <div class="col-md-6">
            <div class="member-label mb-2">นักกีฬาตัวสำรอง (<?= count($subs) ?> คน)</div>
            <ul class="list-unstyled">
                <?php foreach ($subs as $r): ?>
                    <?php $a = $r['athlete']; ?>
                    <li class="mb-1">
                        <i class="fa fa-user text-secondary me-1"></i>
                        <?= $a ? esc($a['username']) : '<em class="text-muted">ไม่พบข้อมูล</em>' ?>
                    </li>
                <?php endforeach ?>
            </ul>
        </div>
        <?php endif ?>
    </div>

    <hr>

    <div class="row">
        <div class="col-md-6">
            <div class="member-label">ผู้จัดการทีม</div>
            <strong><?= $manager ? esc($manager['username']) : '<em class="text-muted">ไม่ระบุ</em>' ?></strong>
        </div>
        <div class="col-md-6">
            <div class="member-label">ผู้ฝึกสอน (โค้ช)</div>
            <strong><?= $coach ? esc($coach['username']) : '<em class="text-muted">ไม่ระบุ</em>' ?></strong>
        </div>
    </div>
</div>
<?php endif ?>

<a class="btn default-btn" href="<?= site_url('member/tournaments') ?>">กลับไปรายการการแข่งขัน</a>
<?= $this->endSection() ?>
