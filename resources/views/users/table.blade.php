<div class="col-12">
    <div class="card mb-4">
        <div class="card-header">
            <h3 class="card-title">User Management</h3>
        </div>
        <!-- /.card-header -->
        <div class="card-body p-0">
            <table class="table table-striped" role="table">
                <thead>
                    <tr>
                        <th style="width: 10px" scope="col">#</th>
                        <th scope="col">Username</th>
                        <th scope="col">Name</th>
                        <th style="width: 200px" scope="col">Tools</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($users as $u)
                    <tr class="align-middle">
                        <td>{{ $loop->iteration }}.</td> <td>{{ $u->email }}</td> <td>{{ $u->name }}</td>  <td>
                            <a class="btn btn-warning btn-sm" href="{{ route('user.edit', $u->id) }}">Edit</a>

                            <form action="{{ route('user.destroy', $u->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('ยืนยันการลบ?')">
                                    Del
                                </button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>

            </table>
        </div>
        <!-- /.card-body -->
    </div>
</div>
