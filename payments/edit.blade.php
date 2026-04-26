<!DOCTYPE html>
<html>
<head>
    <title>Edit Payment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .header { background: white; padding: 15px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .logo { font-size: 18px; font-weight: bold; color: #d9534f; }
        .container { max-width: 500px; margin: 30px auto; padding: 0 15px; }
        .card { background: white; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #333; font-size: 14px; font-weight: bold; }
        select, input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; font-size: 14px; }
        .btn { width: 100%; padding: 10px; background: #d9534f; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 14px; }
        .back { display: inline-block; margin-bottom: 15px; color: #d9534f; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Salon Manager</div>
    </div>

    <div class="container">
        <a href="{{ route('payments.index') }}" class="back">Back</a>
        
        <div class="card">
            <h2 style="margin-bottom: 20px; font-size: 18px;">Edit Payment</h2>
            
            <form method="POST" action="{{ route('payments.update', $payment) }}">
                @csrf @method('PUT')
                
                <div class="form-group">
                    <label>Appointment</label>
                    <select name="appointment_id" required>
                        @foreach($appointments as $a)
                            <option value="{{ $a->id }}" {{ $payment->appointment_id == $a->id ? 'selected' : '' }}>
                                {{ $a->customer_name }} - {{ $a->service->name }} (₱{{ number_format($a->price, 2) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                
                <div class="form-group">
                    <label>Amount (₱)</label>
                    <input type="number" step="0.01" name="amount" value="{{ $payment->amount }}" required>
                </div>
                
                <div class="form-group">
                    <label>Status</label>
                    <select name="status" required>
                        <option value="Paid" {{ $payment->status == 'Paid' ? 'selected' : '' }}>Paid</option>
                        <option value="Unpaid" {{ $payment->status == 'Unpaid' ? 'selected' : '' }}>Unpaid</option>
                        <option value="Pending" {{ $payment->status == 'Pending' ? 'selected' : '' }}>Pending</option>
                    </select>
                </div>
                
                <button type="submit" class="btn">Update</button>
            </form>
        </div>
    </div>
</body>
</html>