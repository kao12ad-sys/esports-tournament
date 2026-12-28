<?= $this->extend('layouts/admin') ?>
<?= $this->section('content') ?>

<style>
.bracket {
    display: flex;
    flex-direction: row;
    overflow-x: auto;
    padding: 20px;
    background: #f8f9fa;
    border-radius: 8px;
    gap: 40px;
}
.round {
    display: flex;
    flex-direction: column;
    justify-content: space-around;
    min-width: 200px;
    position: relative;
}
.match {
    background: #fff;
    border: 1px solid #ddd;
    border-radius: 4px;
    margin: 10px 0;
    box-shadow: 0 2px 4px rgba(0,0,0,0.05);
    position: relative;
    cursor: pointer;
    transition: transform 0.2s;
}
.match:hover {
    transform: scale(1.02);
    border-color: #007bff;
}
.match-team {
    padding: 8px 12px;
    border-bottom: 1px solid #eee;
    display: flex;
    justify-content: space-between;
    align-items: center;
    font-size: 14px;
}
.match-team:last-child {
    border-bottom: none;
}
.match-team.winner {
    font-weight: bold;
    background: #f0fff0;
}
.match-team.loser {
    color: #999;
    background: #fff0f0;
}
.match-team.bye {
    color: #ccc;
    font-style: italic;
}

/* Connectors */
.round:not(:last-child) .match::after {
    content: '';
    position: absolute;
    right: -20px;
    top: 50%;
    width: 20px;
    border-top: 2px solid #ccc;
}
.round:not(:first-child) .match::before {
    content: '';
    position: absolute;
    left: -20px;
    top: 50%;
    width: 20px;
    border-top: 2px solid #ccc;
}
.round:not(:last-child):not(:first-child) {
    /* Vertical connecting lines for intermediate rounds - too complex for pure CSS without exact heights, we skip complex tree lines for simplicity */
}
</style>

<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="mb-0">สายการแข่งขัน: <?= esc($tournament['name']) ?></h3>
    <div>
        <a href="<?= site_url('adminz/schedules') ?>" class="btn btn-secondary btn-sm"><i class="fa fa-arrow-left"></i> กลับ</a>
    </div>
</div>

<?php if (empty($rounds)): ?>
    <div class="alert alert-info">ยังไม่มีสายการแข่งขัน กรุณาสร้างสายการแข่งขันก่อน</div>
<?php else: ?>
    <div class="bracket">
        <?php foreach ($rounds as $rIdx => $round): ?>
            <div class="round">
                <h5 class="text-center text-muted mb-4"><?= esc($round[0]['round_name']) ?></h5>
                <?php foreach ($round as $match): ?>
                    <?php
                        // Competition Type
                        $isTeam = $tournament['competition_type'] === 'team';
                        
                        $teamAName = $match['team_a_id'] === null ? 'Bye' : ($isTeam ? $match['team_a_name'] : $match['user_a_name']);
                        $teamBName = $match['team_b_id'] === null ? 'Bye' : ($isTeam ? $match['team_b_name'] : $match['user_b_name']);
                        
                        $isFinished = $match['status'] === 'finished';
                        $winnerId = $match['winner_team_id'];
                        
                        $teamAClass = '';
                        $teamBClass = '';
                        
                        if ($match['team_a_id'] === null) $teamAClass = 'bye';
                        if ($match['team_b_id'] === null) $teamBClass = 'bye';
                        
                        if ($isFinished && $winnerId) {
                            if ($winnerId == $match['team_a_id']) { $teamAClass .= ' winner'; $teamBClass .= ' loser'; }
                            if ($winnerId == $match['team_b_id']) { $teamBClass .= ' winner'; $teamAClass .= ' loser'; }
                        }
                    ?>
                    <div class="match" onclick="editMatch(<?= htmlspecialchars(json_encode($match)) ?>)">
                        <div class="match-team <?= $teamAClass ?>">
                            <span><?= esc($teamAName ?? 'TBD') ?></span>
                            <span class="badge bg-light text-dark border"><?= esc($match['score_a']) ?></span>
                        </div>
                        <div class="match-team <?= $teamBClass ?>">
                            <span><?= esc($teamBName ?? 'TBD') ?></span>
                            <span class="badge bg-light text-dark border"><?= esc($match['score_b']) ?></span>
                        </div>
                    </div>
                <?php endforeach; ?>
            </div>
        <?php endforeach; ?>
    </div>
<?php endif; ?>

<!-- Modal สำหรับอัปเดตผล -->
<div class="modal fade" id="matchModal" tabindex="-1">
    <div class="modal-dialog">
        <form method="post" id="matchForm">
            <?= csrf_field() ?>
            <input type="hidden" name="_method" value="PUT">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">อัปเดตผลการแข่งขัน</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <div class="modal-body">
                    <div class="row align-items-center mb-3">
                        <div class="col-5 text-end"><strong id="t_a_name">Team A</strong></div>
                        <div class="col-2 text-center">VS</div>
                        <div class="col-5 text-start"><strong id="t_b_name">Team B</strong></div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-6">
                            <label>คะแนน Team A</label>
                            <input type="number" class="form-control" name="score_a" id="f_score_a">
                        </div>
                        <div class="col-6">
                            <label>คะแนน Team B</label>
                            <input type="number" class="form-control" name="score_b" id="f_score_b">
                        </div>
                    </div>
                    <div class="mb-3">
                        <label>ผู้ชนะ</label>
                        <select class="form-select" name="winner_team_id" id="f_winner">
                            <option value="">-- ยังไม่จบการแข่งขัน --</option>
                            <option value="a" id="opt_a">Team A</option>
                            <option value="b" id="opt_b">Team B</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label>สถานะ</label>
                        <select class="form-select" name="status" id="f_status">
                            <option value="pending">รอแข่งขัน (Pending)</option>
                            <option value="finished">แข่งจบแล้ว (Finished)</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">ปิด</button>
                    <button type="submit" class="btn btn-primary">บันทึกผล</button>
                </div>
            </div>
        </form>
    </div>
</div>

<script>
const isTeam = <?= $tournament['competition_type'] === 'team' ? 'true' : 'false' ?>;

function editMatch(match) {
    // ถ้า match ยังไม่มีทีมลงแข่งครบ ห้ามกรอก
    if (!match.team_a_id || !match.team_b_id) {
        alert('แมตช์นี้ยังรอผู้ชนะจากรอบก่อนหน้า');
        return;
    }

    const form = document.getElementById('matchForm');
    form.action = '<?= site_url("adminz/schedules/") ?>' + match.id;
    
    const teamAName = isTeam ? match.team_a_name : match.user_a_name;
    const teamBName = isTeam ? match.team_b_name : match.user_b_name;

    document.getElementById('t_a_name').innerText = teamAName;
    document.getElementById('t_b_name').innerText = teamBName;
    document.getElementById('f_score_a').value = match.score_a;
    document.getElementById('f_score_b').value = match.score_b;
    
    const optA = document.getElementById('opt_a');
    optA.value = match.team_a_id;
    optA.innerText = teamAName;
    
    const optB = document.getElementById('opt_b');
    optB.value = match.team_b_id;
    optB.innerText = teamBName;
    
    document.getElementById('f_winner').value = match.winner_team_id || '';
    document.getElementById('f_status').value = match.status;

    new bootstrap.Modal(document.getElementById('matchModal')).show();
}
</script>

<?= $this->endSection() ?>
