<!DOCTYPE html>
<html>
<head>
    <title>New Service</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: Arial, sans-serif; background: #f0f0f0; }
        .container { max-width: 500px; margin: 30px auto; padding: 0 15px; }
        .card { background: white; padding: 20px; border-radius: 4px; box-shadow: 0 1px 3px rgba(0,0,0,0.1); }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; font-size: 14px; }
        input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 3px; font-size: 14px; }
        .btn { width: 100%; padding: 10px; background: #d9534f; color: white; border: none; border-radius: 3px; cursor: pointer; font-size: 14px; }
        .back { display: inline-block; margin-bottom: 15px; color: #d9534f; text-decoration: none; font-size: 14px; }
    </style>
</head>
<body>
    <div class="container">
        <a href="{{ route('services.index') }}" class="back">Back</a>
        
        <div class="card">
            <h2 style="margin-bottom: 20px; font-size: 18px;">New Service</h2>
            
            <form method="POST" action="{{ route('services.store') }}">
                @csrf
                
                <div class="form-group">
                    <label>Service Name</label>
                    <input type="text" name="name" required>
                </div>
                
                <div class="form-group">
                    <label>Price (₱)</label>
                    <input type="number" step="0.01" name="price" placeholder="0.00" required>
                </div>
                
                <button type="submit" class="btn">Save</button>
            </form>
        </div>
    </div>
</body>
</html>