@if ($errors->any())
  <div style="color: #dc2626; margin-bottom: 15px; font-size: 14px; text-align: left; background-color: #fee2e2; padding: 10px; border-radius: 6px; border: 1px solid #f87171;">
      <ul style="margin: 0; padding-left: 20px;">
          @foreach ($errors->all() as $error)
              <li>{{ $error }}</li>
          @endforeach
      </ul>
  </div>
@endif

@if (session('error'))
  <div style="color: #dc2626; margin-bottom: 15px; font-size: 14px; text-align: left; background-color: #fee2e2; padding: 10px; border-radius: 6px; border: 1px solid #f87171;">
      {{ session('error') }}
  </div>
@endif

@if (session('success'))
  <div style="color: #16a34a; margin-bottom: 15px; font-size: 14px; text-align: left; background-color: #dcfce7; padding: 10px; border-radius: 6px; border: 1px solid #86efac;">
      {{ session('success') }}
  </div>
@endif
