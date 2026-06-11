<?php
include 'layout.php';
render_layout_start("Dashboard Kasir - Input Quality");
?>

<style>
padding:20px 30px;
/* QUALITY FORM FILTER */
.filter-container {
display: flex;
gap: 20px;
margin-bottom: 30px;
flex-wrap: wrap;
}

.form-group {
flex: 1;
min-width: 220px;
display: flex;
flex-direction: column;
gap: 8px;
}

.form-group label {
font-weight: 600;
color: #3b2314;
font-size: 18px;
}

.form-group input, .form-group select {
width: 100%;
height: 45px;
border: 2px solid #6e4a2d;
border-radius: 12px;
padding: 0 15px;
background-color: #fcf6f0;
color: #3b2314;
outline: none;
font-size: 14px;
}

/* TABLE CONTROL */
.table-responsive {
overflow-x: auto;
margin-bottom: 25px;
}

.quality-table {
width: 100%;
border-collapse: collapse;
background-color: #fff;
}

.quality-table th, .quality-table td {
border: 1px solid #3b2314;
padding: 12px;
text-align: center;
font-size: 14px;
color: #3b2314;
}

.quality-table th {
background-color: #d3aa78;
font-weight: 600;
}

.select-table {
width: 100%;
max-width: 120px;
height: 35px;
border: 1px solid #6e4a2d;
border-radius: 8px;
background-color: #fff;
text-align: center;
outline: none;
cursor: pointer;
}

.input-table {
width: 100%;
padding: 6px;
border: none;
outline: none;
background: transparent;
font-size: 14px;
}

/* NOTES AREA */
.notes-container {
display: flex;
flex-direction: column;
gap: 8px;
margin-bottom: 30px;
}

.notes-container label {
font-weight: 600;
color: #3b2314;
font-size: 16px;
}

.notes-container textarea {
width: 100%;
height: 120px;
padding: 15px;
border: 2px solid #6e4a2d;
border-radius: 12px;
background-color: #fcf6f0;
resize: none;
outline: none;
font-size: 14px;
}

/* FORM BUTTONS */
.action-buttons {
display: flex;
justify-content: flex-end;
gap: 15px;
margin-bottom: 20px;
}

.btn {
padding: 12px 40px;
border-radius: 25px;
font-size: 14px;
font-weight: 600;
cursor: pointer;
border: none;
transition: .3s;
}

.btn-batal {
background-color: #fcf6f0;
color: #3b2314;
border: 2px solid #6e4a2d;
}

.btn-batal:hover {
background-color: #ebdcd0;
}

.btn-simpan {
background-color: #3b2314;
color: #fff;
}

.btn-simpan:hover {
background-color: #57351e;
}

/* RESPONSIVE */
.mobile-btn{
display:none;
font-size:25px;
cursor:pointer;
}

@media(max-width:768px){
.sidebar{
position:fixed;
left:-260px;
top:0;
height:100%;
z-index:1000;
transition:.4s;
}

.sidebar.show{
left:0;
}

.mobile-btn{
display:block;
}

.topbar{
padding:15px;
}

.main{
padding:15px;
}

.main h1{
font-size:24px;
}

.date{
display:none;
}

.filter-container {
flex-direction: column;
gap: 15px;
}

.form-group {
width: 100%;
}
}
</style>
            <h1>Input Quality Produk</h1>
            
            <form action="proses_quality.php" method="POST">
                
                <div class="filter-container">
                    <div class="form-group">
                        <label>Produk</label>
                        <select name="produk" required>
                            <option value="">Pilih Produk</option>
                            <option value="latte">Latte</option>
                            <option value="americano">Americano</option>
                            <option value="brownie">Brownie</option>
                        </select>
                    </div>
                    <div class="form-group">
                        <label>Tanggal</label>
                        <input type="date" name="tanggal" required>
                    </div>
                    <div class="form-group">
                        <label>Bacth/Kode</label>
                        <input type="text" name="batch_kode" placeholder="Masukan kode bacth" required>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="quality-table">
                        <thead>
                            <tr>
                                <th style="width: 8%;">NO</th>
                                <th style="width: 27%;">Parameter</th>
                                <th style="width: 15%;">Satuan</th>
                                <th style="width: 15%;">Standart</th>
                                <th style="width: 15%;">Hasil</th>
                                <th style="width: 20%;">Keterangan</th>
                            </tr>
                        </thead>
                        <tbody>
                            <tr>
                                <td>1</td>
                                <td style="text-align: left; padding-left: 15px;">Aroma</td>
                                <td>Skala (1-10)</td>
                                <td>Min. 4</td>
                                <td>
                                    <select class="select-table" name="hasil_aroma">
                                        <option value="">Pilih ▼</option>
                                        <option value="3">3</option>
                                        <option value="4">4</option>
                                        <option value="5">5</option>
                                        <option value="6">6</option>
                                        <option value="7">7</option>
                                        <option value="8">8</option>
                                        <option value="9">9</option>
                                        <option value="10">10</option>
                                    </select>
                                </td>
                                <td><input type="text" name="ket_aroma" class="input-table" placeholder="..."></td>
                            </tr>
                            <tr>
                                <td>2</td>
                                <td style="text-align: left; padding-left: 15px;">Rasa</td>
                                <td>-</td>
                                <td>-</td>
                                <td>
                                    <select class="select-table" name="hasil_rasa">
                                        <option value="">Pilih ▼</option>
                                        <option value="Sesuai">Sesuai</option>
                                        <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    </select>
                                </td>
                                <td><input type="text" name="ket_rasa" class="input-table" placeholder="..."></td>
                            </tr>
                            <tr>
                                <td>3</td>
                                <td style="text-align: left; padding-left: 15px;">Warna</td>
                                <td>-</td>
                                <td>-</td>
                                <td>
                                    <select class="select-table" name="hasil_warna">
                                        <option value="">Pilih ▼</option>
                                        <option value="Sesuai">Sesuai</option>
                                        <option value="Tidak Sesuai">Tidak Sesuai</option>
                                    </select>
                                </td>
                                <td><input type="text" name="ket_warna" class="input-table" placeholder="..."></td>
                            </tr>
                        </tbody>
                    </table>
                </div>

                <div class="notes-container">
                    <label>Catatan</label>
                    <textarea name="catatan" placeholder="Masukan Catatan (Opsional)"></textarea>
                </div>

                <div class="action-buttons">
                    <button type="button" class="btn btn-batal" onclick="window.history.back()">Batal</button>
                    <button type="submit" class="btn btn-simpan">Simpan</button>
                </div>

            </form>

<?php render_layout_end(); ?>