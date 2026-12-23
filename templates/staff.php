<?php $title = 'Pegawai'; $heading = 'Pegawai'; $sub = 'Akun admin dan pegawai'; ?>
<div class="dash" style="grid-template-columns:minmax(0,1fr) 340px">
  <div class="card"><div class="table-wrap"><table class="table">
    <thead><tr><th>Nama</th><th>Username</th><th>Role</th><th>Status</th><th></th></tr></thead><tbody>
    <?php foreach ($rows as $u): ?><tr>
      <td class="cell-main"><?= e($u['nama']) ?></td><td><?= e($u['username']) ?></td><td><span class="badge <?= $u['role'] === 'Admin' ? 'b-info' : '' ?>"><?= e($u['role']) ?></span></td>
      <td><span class="badge <?= $u['aktif'] ? 'b-success' : 'b-danger' ?>"><?= $u['aktif'] ? 'Aktif' : 'Nonaktif' ?></span></td>
      <td class="actions"><a class="btn btn-sm btn-icon" href="<?= e(url('/pegawai?edit=' . $u['id'])) ?>"><?= icon('edit', 16) ?></a><?php if ((int)$u['id'] !== (int)$user['id']): ?><?= del_form(url('/pegawai/' . $u['id'] . '/hapus'), 'Hapus akun ini?') ?><?php endif; ?></td></tr>
    <?php endforeach; ?>
  </tbody></table></div></div>
  <div class="card"><div class="card-head"><h3><?= $edit ? 'Ubah' : 'Tambah' ?> Pegawai</h3></div>
    <form method="post" action="<?= e(url('/pegawai')) ?>" autocomplete="off"><?= csrf_field() ?><input type="hidden" name="id" value="<?= e($edit['id'] ?? '') ?>">
      <div class="field"><label>Nama</label><input type="text" name="nama" value="<?= e($edit['nama'] ?? '') ?>" required></div>
      <div class="field"><label>Username</label><input type="text" name="username" value="<?= e($edit['username'] ?? '') ?>" required></div>
      <div class="field"><label>Password <?php if ($edit): ?><span class="muted small">(kosongkan jika tidak diubah)</span><?php endif; ?></label><input type="password" name="password" <?= $edit ? '' : 'required' ?> minlength="6"></div>
      <div class="field"><label>Role</label><select name="role"><option <?= selected($edit && $edit['role'] === 'Pegawai') ?>>Pegawai</option><option <?= selected($edit && $edit['role'] === 'Admin') ?>>Admin</option></select></div>
      <label class="check mb"><input type="checkbox" name="aktif" <?= checked(!$edit || $edit['aktif']) ?>> Akun aktif</label>
      <div class="row"><button class="btn btn-primary">Simpan</button><?php if ($edit): ?><a class="btn" href="<?= e(url('/pegawai')) ?>">Batal</a><?php endif; ?></div>
    </form></div>
</div>
