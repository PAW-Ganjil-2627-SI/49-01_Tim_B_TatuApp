Nama Topik<br>
<input type="text" name="nama_topik" value="{{ old('nama_topik', $topik->nama_topik ?? '') }}"><br>
@error('nama_topik') <div class="error">{{ $message }}</div> @enderror

Rumpun Ilmu<br>
<select name="rumpun_ilmu">
    @foreach (['Sistem Informasi', 'Informatika', 'DKV'] as $r)
        <option value="{{ $r }}" {{ old('rumpun_ilmu', $topik->rumpun_ilmu ?? '') == $r ? 'selected' : '' }}>
            {{ $r }}
        </option>
    @endforeach
</select><br>
@error('rumpun_ilmu') <div class="error">{{ $message }}</div> @enderror

Kata Kunci<br>
<input type="text" name="kata_kunci" placeholder="pisahkan dengan koma"
       value="{{ old('kata_kunci', $topik->kata_kunci ?? '') }}"><br>

Fokus Penelitian<br>
<textarea name="fokus_penelitian" rows="3" cols="40">{{ old('fokus_penelitian', $topik->fokus_penelitian ?? '') }}</textarea><br>

<button type="submit" class="button">Simpan</button>