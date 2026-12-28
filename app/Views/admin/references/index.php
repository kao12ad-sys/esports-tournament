<?= $this->extend('layouts/admin') ?>

<?= $this->section('content') ?>
<div class="row">
    <!-- Sidebar for Tables -->
    <div class="col-md-3">
        <div class="card card-box">
            <div class="card-head">
                <header>ตั้งค่าตารางอ้างอิง</header>
            </div>
            <div class="card-body no-padding height-9">
                <ul class="list-group list-group-flush">
                    <?php foreach ($tables as $key => $table): ?>
                        <a href="<?= site_url('adminz/references/' . $key) ?>" class="list-group-item list-group-item-action <?= $currentTable === $key ? 'active' : '' ?>">
                            <?= esc($table['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </ul>
            </div>
        </div>
    </div>

    <!-- Main Content for Selected Table -->
    <div class="col-md-9">
        <div class="card card-box">
            <div class="card-head">
                <header><?= esc($tables[$currentTable]['label']) ?></header>
            </div>
            <div class="card-body">
                
                <!-- Add New Form -->
                <form action="<?= site_url('adminz/references/' . $currentTable . '/store') ?>" method="post" class="mb-4">
                    <?= csrf_field() ?>
                    <div class="row align-items-end">
                        <?php foreach ($tables[$currentTable]['fields'] as $field => $label): ?>
                            <div class="col-md-<?= $currentTable === 'ref_games' ? '4' : '8' ?> mb-3">
                                <label><?= esc($label) ?></label>
                                <?php if ($field === 'is_open'): ?>
                                    <select name="<?= esc($field) ?>" class="form-select" required>
                                        <option value="1">ใช่ (เปิด)</option>
                                        <option value="0">ไม่ใช่ (ปิด)</option>
                                    </select>
                                <?php elseif ($field === 'active_players' || $field === 'substitute_players'): ?>
                                    <input type="number" name="<?= esc($field) ?>" class="form-control" min="0" required>
                                <?php else: ?>
                                    <input type="text" name="<?= esc($field) ?>" class="form-control" required>
                                <?php endif; ?>
                            </div>
                        <?php endforeach; ?>
                        <div class="col-md-4 mb-3">
                            <button type="submit" class="btn btn-primary w-100"><i class="fa fa-plus"></i> เพิ่มข้อมูล</button>
                        </div>
                    </div>
                </form>

                <hr>

                <!-- Data Table -->
                <div class="table-responsive mt-3">
                    <table class="table table-striped table-hover">
                        <thead>
                            <tr>
                                <th>รหัส (ID)</th>
                                <?php foreach ($tables[$currentTable]['fields'] as $field => $label): ?>
                                    <th><?= esc($label) ?></th>
                                <?php endforeach; ?>
                                <th class="text-center" width="150">จัดการ</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if (empty($items)): ?>
                                <tr>
                                    <td colspan="10" class="text-center">ไม่พบข้อมูลในตารางนี้</td>
                                </tr>
                            <?php else: ?>
                                <?php foreach ($items as $item): ?>
                                    <tr>
                                        <td><?= esc($item[$pkField]) ?></td>
                                        <?php foreach ($tables[$currentTable]['fields'] as $field => $label): ?>
                                            <td>
                                                <?php 
                                                    if ($field === 'is_open') {
                                                        echo $item[$field] ? '<span class="badge badge-success">เปิด</span>' : '<span class="badge badge-danger">ปิด</span>';
                                                    } else {
                                                        echo esc($item[$field]);
                                                    }
                                                ?>
                                            </td>
                                        <?php endforeach; ?>
                                        <td class="text-center">
                                            <div class="d-flex justify-content-center" style="gap: 5px;">
                                                <button class="btn btn-primary btn-xs" type="button" data-bs-toggle="collapse" data-bs-target="#edit-<?= $item[$pkField] ?>"><i class="fa fa-pen"></i> แก้ไข</button>
                                                <?php if (session('role') === 'admin'): ?>
                                                <form action="<?= site_url('adminz/references/' . $currentTable . '/delete/' . $item[$pkField]) ?>" method="post" class="m-0" onsubmit="return confirm('ยืนยันการลบข้อมูลนี้หรือไม่?');">
                                                    <?= csrf_field() ?>
                                                    <button type="submit" class="btn btn-danger btn-xs"><i class="fa fa-trash"></i> ลบ</button>
                                                </form>
                                                <?php endif ?>
                                            </div>
                                        </td>
                                    </tr>
                                    <tr class="collapse" id="edit-<?= $item[$pkField] ?>">
                                        <td colspan="10" class="bg-light">
                                            <form action="<?= site_url('adminz/references/' . $currentTable . '/update/' . $item[$pkField]) ?>" method="post">
                                                <?= csrf_field() ?>
                                                <div class="row align-items-end">
                                                    <?php foreach ($tables[$currentTable]['fields'] as $field => $label): ?>
                                                        <div class="col-md-<?= $currentTable === 'ref_games' ? '4' : '8' ?> mb-3">
                                                            <label><?= esc($label) ?></label>
                                                            <?php if ($field === 'is_open'): ?>
                                                                <select name="<?= esc($field) ?>" class="form-select" required>
                                                                    <option value="1" <?= $item[$field] ? 'selected' : '' ?>>ใช่ (เปิด)</option>
                                                                    <option value="0" <?= !$item[$field] ? 'selected' : '' ?>>ไม่ใช่ (ปิด)</option>
                                                                </select>
                                                            <?php elseif ($field === 'active_players' || $field === 'substitute_players'): ?>
                                                                <input type="number" name="<?= esc($field) ?>" class="form-control" value="<?= esc($item[$field]) ?>" min="0" required>
                                                            <?php else: ?>
                                                                <input type="text" name="<?= esc($field) ?>" class="form-control" value="<?= esc($item[$field]) ?>" required>
                                                            <?php endif; ?>
                                                        </div>
                                                    <?php endforeach; ?>
                                                    <div class="col-md-4 mb-3">
                                                        <button type="submit" class="btn btn-success w-100"><i class="fa fa-save"></i> บันทึกการแก้ไข</button>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<?= $this->endSection() ?>
