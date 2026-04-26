<!DOCTYPE html>
<html>
<head>
    <title>Services</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .header { background: white; padding: 15px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; justify-content: space-between; }
        .logo { font-size: 18px; font-weight: bold; color: #d9534f; }
        .nav a { margin-left: 15px; color: #333; text-decoration: none; }
        .container { max-width: 800px; margin: 20px auto; padding: 0 15px; }
        .card { background: white; padding: 15px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .btn { display: inline-block; padding: 8px 15px; background: #d9534f; color: white; text-decoration: none; border-radius: 3px; font-size: 14px; margin-bottom: 15px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f9f9f9; }
        .success { background: #dff0d8; color: #3c763d; padding: 10px; border-radius: 3px; margin-bottom: 15px; }
        .edit-btn { background: #337ab7; color: white; border: none; padding: 4px 8px; border-radius: 3px; cursor: pointer; text-decoration: none; font-size: 12px; display: inline-block; }
        .delete-btn { background: #777; color: white; border: none; padding: 4px 8px; border-radius: 3px; cursor: pointer; font-size: 12px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Salon Manager</div>
        <div class="nav">
            <a href="{{ route('dashboard') }}">Dashboard</a>
            <a href="{{ route('appointments.index') }}">Appointments</a>
            <a href="{{ route('payments.index') }}">Payments</a>
            <a href="{{ route('services.index') }}">Services</a>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 15px;">
                <h2>Services</h2>
                <a href="{{ route('services.create') }}" class="btn">New Service</a>
            </div>
            
            @if(session('success'))
                <div class="success">{{ session('success') }}</div>
            @endif

            <table>
                <thead>
                    <tr><th>Service Name</th><th>Price</th><th>Actions</th></tr>
                </thead>
                <tbody>
                    @foreach($services as $s)
                    <tr>
                        <td>{{ $s->name }}</td>
                        <td>₱{{ number_format($s->price, 2) }}</td>
                        <td>
                            <a href="{{ route('services.edit', $s) }}" class="edit-btn">Edit</a>
                            <form action="{{ route('services.destroy', $s) }}" method="POST" style="display: inline;">
                                @csrf @method('DELETE')
                                <button type="submit" class="delete-btn" onclick="return confirm('Delete?')">Delete</button>
                            </form>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</body>
</html>