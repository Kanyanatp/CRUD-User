<form action="{{ route('user.update', $user->id) }}" method="POST">
    @csrf
    @method('PUT') <input type="text" name="name" value="{{ $user->name }}" class="form-control">
    <input type="email" name="email" value="{{ $user->email }}" class="form-control">
    <input type="password" name="password" placeholder="ใส่รหัสใหม่หากต้องการเปลี่ยน" class="form-control">

    <button type="submit" class="btn btn-primary">บันทึกการแก้ไข</button>
</form>
