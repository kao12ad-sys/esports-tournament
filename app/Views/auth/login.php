<?= $this->extend('layouts/public') ?>
<?= $this->section('content') ?>
<section class="login-shell">
    <div class="login-intro">
        <div>
            <div class="muted mb-2">National Esports Tournament Platform</div>
            <h1>ยินดีต้อนรับ</h1>
            <p>นักกีฬา ผู้จัดการทีม และผู้ฝึกสอน เข้าสู่ระบบได้จากหน้านี้</p>
        </div>
    </div>

    <form method="post" action="<?= site_url('login') ?>" class="login-panel">
        <?= csrf_field() ?>
        <h3 class="text-white mb-3">เข้าสู่ระบบ</h3>

        <?php if (session('error')): ?><div class="alert alert-danger"><?= session('error') ?></div><?php endif ?>
        <?php if (session('success')): ?><div class="alert alert-success"><?= session('success') ?></div><?php endif ?>

        <label>ชื่อผู้ใช้ หรืออีเมล</label>
        <input class="form-control mb-3" type="text" name="login" value="<?= esc(old('login')) ?>" required autocomplete="username">

        <label>รหัสผ่าน</label>
        <input class="form-control mb-3" type="password" name="password" required minlength="8" autocomplete="current-password">

        <button class="login-submit" type="submit">เข้าสู่ระบบ</button>
        <p class="muted mt-3 mb-0">ยังไม่มีบัญชีนักกีฬา? <a href="<?= site_url('register') ?>">สมัครสมาชิก</a></p>
    </form>
</section>
<?= $this->endSection() ?>
