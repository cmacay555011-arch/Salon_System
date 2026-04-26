<!DOCTYPE html>
<html>
<head>
    <title>Salon Dashboard</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .header { background: white; padding: 15px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); display: flex; justify-content: space-between; align-items: center; }
        .logo { font-size: 18px; font-weight: bold; color: #d9534f; }
        .nav a { margin-left: 15px; color: #333; text-decoration: none; padding: 5px 8px; }
        .nav a:hover { color: #d9534f; }
        .container { max-width: 1200px; margin: 20px auto; padding: 0 15px; }
        .card { background: white; padding: 15px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .card h2 { margin-bottom: 15px; color: #333; font-size: 16px; border-bottom: 1px solid #eee; padding-bottom: 8px; }
        table { width: 100%; border-collapse: collapse; }
        th, td { padding: 10px; text-align: left; border-bottom: 1px solid #eee; font-size: 14px; }
        th { background: #f9f9f9; font-weight: 600; }
        .btn { display: inline-block; padding: 8px 15px; background: #d9534f; color: white; text-decoration: none; border-radius: 3px; font-size: 14px; border: none; cursor: pointer; }
        .btn:hover { background: #c9302c; }
        .logout-btn { background: #777; }
        .logout-btn:hover { background: #666; }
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
            <form method="POST" action="{{ route('logout') }}" style="display: inline;">
                @csrf
                <button type="submit" class="btn logout-btn" style="padding: 5px 10px;">Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="card">
            <h2>Recent Appointments</h2>
            <table>
                <thead>
                    <tr><th>Customer</th><th>Service</th><th>Date</th><th>Time</th><th>Price</th></tr>
                </thead>
                <tbody>
                    @foreach($recentAppointments as $a)
                    <tr>
                        <td>{{ $a->customer_name }}</td>
                        <td>{{ $a->service->name }}</td>
                        <td>{{ $a->date }}</td>
                        <td>{{ $a->time }}</td>
                        <td>₱{{ number_format($a->price, 2) }}</td>
                    </tr>
                    @endforeach
                    @if($recentAppointments->count() == 0)
                    <tr>
                        <td colspan="5" style="text-align: center;">No appointments yet</td>
                    </tr>
                    @endif
                </tbody>
            </table>
            <div style="margin-top: 15px;">
                <a href="{{ route('appointments.create') }}" class="btn">New Appointment</a>
            </div>
        </div>
    </div>
</body>
</html>