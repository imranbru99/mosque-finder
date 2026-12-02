@extends('layouts.app')

@section('title', 'Masjidnear')

@section('content')
<section class="hero">
    <div class="wrap hero-inner">
        <p class="eyebrow">Islam</p>
        <h1>Masjidnear</h1>
        <p>Masjidnear lists a masjid, the city, the jumuah time, and whether sisters have a prayer space of their own.</p>
        <p>3 December 2026 is 23 Jumada al-Thani 1448 on the Umm al-Qura table published by Islamic Relief, and Rajab begins around 10 December. Ramadan 1447 was kept in February and March 2026. Ramadan 1448 is expected to start on the evening of 7 February 2027, still subject to local moon sighting. Prayer times follow the method a city actually uses: Umm al-Qura, Muslim World League, ISNA, Egyptian, or Karachi.</p>
        <div class="hero-ctas"><a class="btn btn-primary" href="/admin">Open Masjids</a></div>
        <ul><li><strong>Masjid</strong> — recorded on each masjids row.</li><li><strong>City</strong> — recorded on each masjids row.</li><li><strong>Jumuah</strong> — recorded on each masjids row.</li><li><strong>Sisters space</strong> — recorded on each masjids row.</li><li><strong>Khutbah</strong> — recorded on each masjids row.</li><li><strong>Last visit</strong> — recorded on each masjids row.</li><li><strong>Directions</strong> — recorded on each masjids row.</li></ul>
    </div>
</section>
@endsection
