<!DOCTYPE html>
<html>
<head>
    <title>Edit Appointment</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .header { background: white; padding: 15px 20px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .logo { font-size: 18px; font-weight: bold; color: #d9534f; }
        .container { max-width: 500px; margin: 30px auto; padding: 0 15px; }
        .card { background: white; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; color: #333; font-size: 14px; font-weight: bold; }
        input, select { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; font-size: 14px; }
        .btn { width: 100%; padding: 10px; background: #d9534f; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 14px; }
        .back { display: inline-block; margin-bottom: 15px; color: #d9534f; text-decoration: none; font-size: 14px; }
        .error { color: #d9534f; font-size: 12px; margin-top: 4px; }
    </style>
</head>
<body>
    <div class="header">
        <div class="logo">Salon Manager</div>
    </div>

    <div class="container">
        <a href="{{ route('appointments.index') }}" class="back">Back</a>
        
        <div class="card">
            <h2 style="margin-bottom: 20px; font-size: 18px;">Edit Appointment</h2>
            
            <form method="POST" action="{{ route('appointments.update', $appointment) }}">
                @csrf @method('PUT')
                
                <div class="form-group">
                    <label>Customer Name</label>
                    <input type="text" name="customer_name" value="{{ $appointment->customer_name }}" required>
                    @error('customer_name') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label>Contact</label>
                    <input type="text" name="contact" value="{{ $appointment->contact }}" required>
                    @error('contact') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label>Service</label>
                    <select name="service_id" required>
                        @foreach($services as $s)
                            <option value="{{ $s->id }}" {{ $appointment->service_id == $s->id ? 'selected' : '' }}>
                                {{ $s->name }} - ₱{{ number_format($s->price, 2) }}
                            </option>
                        @endforeach
                    </select>
                    @error('service_id') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label>Date</label>
                    <input type="date" name="date" value="{{ $appointment->date }}" required>
                    @error('date') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <div class="form-group">
                    <label>Time (e.g., 10:00 AM, 2:30 PM)</label>
                    <input type="text" name="time" value="{{ $appointment->time }}" placeholder="10:00 AM" required>
                    @error('time') <div class="error">{{ $message }}</div> @enderror
                </div>
                
                <button type="submit" class="btn">Update</button>
            </form>
        </div>
    </div>
</body>
</html>