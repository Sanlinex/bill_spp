<x-layout>

<form action="{{route('register.store')}}" method='post'>
    @csrf
<div class="wraplog">
    <div class="log">
        <ul>
            <li>
                <h2>Admin-SPP</h2>
            </li>
            <li>
                <label for="">Nama</label>
                <input type="text" name="nama" id="name">
                @error('name')
                    <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">Username</label>
                <input type="text" name="username" id="username">
                @error('username')
                    <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <label for="">email</label>
                <input type="text" name="email" id="email">
                @error('email')
                    <p class='warn'>{{$message}}</p>
                @enderror
            </li>
            <li>
                <label for="">Password</label>
                <input type="password" name="password" id="password">
                @error('password')
                    <p class='warn'>{{$message}}</p>
                @enderror
            </li>
             <li>
                <label for="">level</label>
                <select name="level" id="">
                    <option value="admin">Administrator</option>
                    <option value="petugas">Petugas</option>
                </select>
            </li>
             <li>
                <button type='submit'>Log in</button>
            </li>
        </ul>
    </div>
</div>
</form>

</x-layout>