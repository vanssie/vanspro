<html>
    <head>
        <title>input siswa</title>
    </head>
    <body bgcolor="white">
       <from action="tampilansiswa.php" metodh="post">
        <b>PENGELOLAAN DATA SISWA</b>
        <br>
        <pre>
            Nama :<input type="teks" name="Nama" size="25" maxiength="50">
            Alamat :<input type="teks" name="Alamat" size="25" maxiength="50">
        </pre>
        jenis kelamin:
        <input type="radio" name="jeniskelamin" value="laki-laki">laki-laki
        <input type="radio" name="jeniskelamin" value="perempua">perempuan
        <p>
            pekerjaan:
            <select name="pekerjaan">
                <option value="-pilih-"></option>
                <option value="pelajar">pelajar</option>
                <option value="karyawan">karyawan</option>
                <option value="wirausaha">wirausaha</option>
                <option value="lain=lain">lain-lain</option>
            </select>
            <p>
                hobi:
                <input type="checkbox" name="hobi1" value="bacanovel">bacanovel
                <input type="checkbox" name="hobi2" value="musil">musik
                <input type="checkbox" name="hobi3" value="scrol">scrol
            </p>
            <p>
                <input type="sumbit" value="kirim"> <input type="reset" value="batal">
            </p>
        </p>
       </from> 
    </body>
</html>