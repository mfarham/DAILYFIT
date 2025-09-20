<?php
include "koneksi.php";
$query  = mysqli_query($koneksi,"SELECT * FROM pembelian");
?>
<form action="" method="post">
    <table border="1" cellpadding="0" cellspacing="0">
        <tr>
            <th>Kode pembelian</th>
            <th>Nama User</th>
            <th>Tanggal pembelian</th>
            <th>Total Pembelian</th>
        </tr>
        <?php if(mysqli_num_rows($query)>0){ ?>
        <?php
            $no = 1;
            while($data = mysqli_fetch_array($query)){
        ?>
        <tr>
            <td><?php echo $data["id_pembelian"];?></td>
            <td><?php echo $data["nama_user"];?></td>
            <td><?php echo $data["tanggal_pembelian"];?></td>
            <td><?php echo $data["total_pembelian"];?></td>
            <td>
                <a href='edit.php?update=$tampil[id_pembelian]'>
                <input type='button' value='Edit'>
                </a>
            </td>
            <td>
            <a href='delete.php?hapus=$tampil[id_pembelian]' onClick=\"return confirm('Yakin akan menghapus data');\">
                <input type='button' value='Hapus'>
            </td>
        </tr>
        <?php $no++; } ?>
        <?php } ?>
    </table>
</form>