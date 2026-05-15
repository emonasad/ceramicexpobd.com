@extends('layouts.frontend')
@section('content')
    <main>
        <section class="page-title-area mtitle">
            <div class="container">
                <!--<h1 class="page-title text-center">{{ $title }}</h1>-->
                 <h1 class="page-title text-center">Seminar Guest and Speakers</h1>
            </div>
        </section>

        <section class="page-content-area">
            <div class="container">
                
                <div style="padding-top:100px; padding-bottom:100px;">
                    <p style="text-align:center; font-weight:bold; font-size:30px;">Coming Soon</p>
                    
                </div>
                
                
                
                <div class="row">
                    @forelse ($speakers as $speaker)
                        <div class="col-md-6 col-lg-3">
                            <div class="seminar_speaker text-center">
                                <div class="speaker_image" style="background-image: url('{{ $speaker->image->getUrl() }}')">
                                </div>
                                <div class="content">
                                    <div class="name">{{ $speaker->name }}</div>
                                    <div class="designation">{{ $speaker->designation }}</div>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="col-md-12">
                            <!--<p class="text-danger page-title text-center">coming soon</p>-->
                            
                            
                            
                           

<style>
  :root {
    --primary-color: #2c3e50;
    --accent-color: #3498db;
    --bg-color: #f4f7f6;
    --border-color: #d1d1d1;
    /* নতুন Gradient এর রঙ */
    --mobile-header-start-color: #c9212a;
    --mobile-header-end-color: #a31b23; /* c9212a এর একটু গাঢ় শেড */
  }

  /*body {*/
  /*  font-family: 'Roboto', sans-serif;*/
  /*  margin: 0;*/
  /*  padding: 20px;*/
  /*  background: var(--bg-color);*/
  /*  color: #333;*/
  /*}*/

  .table-wrapper {
    max-width: 1200px;
    margin: 0 auto;
    background: #fff;
    border-radius: 8px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    overflow: hidden;
    border: 1px solid var(--border-color);
  }

  /* --- DESKTOP TABLE STYLES --- */
  table {
    width: 100%;
    border-collapse: collapse;
  }

  th, td {
    padding: 15px;
    text-align: left;
    vertical-align: top;
    border-bottom: 1px solid var(--border-color);
    border-right: 1px solid var(--border-color);
    line-height: 1.6;
  }

  th:last-child, td:last-child {
    border-right: none;
  }

  th {
    background: var(--primary-color);
    color: #fff;
    font-weight: 500;
    text-transform: uppercase;
    font-size: 0.9rem;
    letter-spacing: 0.5px;
    border-bottom: 2px solid #c9212a;
  }

  tr:hover {
    background-color: #f9f9f9;
  }

  strong {
    color: var(--primary-color);
  }

  /* --- MOBILE RESPONSIVE STYLES --- */
  @media (max-width: 768px) {
    /*body { padding: 10px; }*/
    /*.table-wrapper { background: transparent; box-shadow: none; border: none; }*/
    
    table, thead, tbody, th, td, tr { display: block; }
    thead { display: none; }

    tr {
      background: #fff;
      border-radius: 12px;
      margin-bottom: 20px;
      box-shadow: 0 5px 15px rgba(0,0,0,0.08);
      overflow: hidden;
    }

    td {
      border: none; 
      border-bottom: 1px solid #eee;
      padding: 15px 20px;
      position: relative;
    }

    td:last-child { border-bottom: none; }

    td::before {
      content: attr(data-label);
      display: block;
      font-size: 0.75rem;
      text-transform: uppercase;
      font-weight: bold;
      color: #888;
      margin-bottom: 8px;
    }

    /* Mobile Header Styling (Updated with Red Gradient) */
    tr td:first-child {
      background: linear-gradient(135deg, var(--mobile-header-start-color) 0%, var(--mobile-header-end-color) 100%);
      color: white;
      text-align: center;
      padding: 20px;
      border-top-left-radius: 12px; /* কার্ডের উপরের বাম দিকের বাঁকানো অংশ */
      border-top-right-radius: 12px; /* কার্ডের উপরের ডান দিকের বাঁকানো অংশ */
      border-bottom: none; /* মোবাইলে এই সেকশনের নিচে বর্ডার থাকবে না */
    }
    tr td:first-child strong { color: white; font-size: 1.2rem; }
    tr td:first-child::before { display: none; }

    /* For the horizontal line in the mobile header (Date/Session) */
    tr td:first-child div[style*="border-top"] {
        border-top: 1px solid rgba(255,255,255,0.4) !important; /* বর্ডারের কালার হালকা সাদা */
    }
  }
</style>


<!--<div class="table-wrapper">-->
<!--<table>-->
<!--  <thead>-->
<!--    <tr>-->
<!--      <th width="15%">Date/Session</th>-->
<!--      <th width="25%">Topic</th>-->
<!--      <th width="30%">Resource Person / Facilitator</th>-->
<!--      <th width="30%">Guests</th>-->
<!--    </tr>-->
<!--  </thead>-->
<!--  <tbody>-->

<!--    <tr>-->
<!--      <td data-label="Date/Session">-->
<!--        <strong>Seminar-1<br>Day 2</strong><br>-->
<!--        <span style="font-size: 0.9em; opacity: 0.9;">Friday, 28 Nov, 2025</span><br>-->
<!--        <div style="margin-top: 8px; border-top: 1px solid rgba(0,0,0,0.1); padding-top:8px;">-->
<!--            <strong>10:30 am - 12:30 pm</strong>-->
<!--        </div>-->
<!--      </td>-->

<!--      <td data-label="Topic">-->
<!--        Energy Efficiency Strategies for Industry in Bangladesh: Challenges and Opportunities.-->
<!--      </td>-->

<!--      <td data-label="Resource Person">-->
<!--        <div style="margin-bottom: 10px;">-->
<!--            <strong style="color:#d35400">Key Note Speaker</strong><br>-->
<!--            <strong>Engr. Toufiq Rahman</strong><br>-->
<!--           Assistant Director-->
<!--Sustainable and Renewable Energy Development Authority (SREDA)-->
<!--        </div>-->
<!--        <strong>Panelist</strong>-->
<!--        <ul style="margin: 5px 0 0 0; padding-left: 20px;">-->
<!--            <li><strong>Mr. Tanvir Ebne Bashar</strong>, Unit Head-->
<!--Industrial & Energy Efficiency Finance-->
<!--Infrastructure Development Company Limited (IDCOL)</li>-->
<!--            <li><strong>Mr. Tanzeem Chowdhury</strong>,Chief Executive Officer (CEO) Omera LPG</li>-->
<!--            <li><strong>Mr. Babor Hossain</strong>, Consultant-->
<!--Business Development-->
<!--Khadim Ceramics Ltd.</li>-->
<!--        </ul>-->
<!--      </td>-->

<!--      <td data-label="Guests">-->
<!--        <strong>Session Chair:</strong> <b>Mr. Md. Mamunur Rashid</b> FCMA-->
<!--Senior Vice President, BCMEA &-->
<!--Additional Managing Director-->
<!--X Ceramics Ltd.<br><br>-->
<!--        <strong>Chief Guest:</strong><br>-->
<!--        <strong>Mr. S. M Monirul Islam</strong>, Deputy Chief Executive Officer & CFO-->
<!--Infrastructure Development Company Limited (IDCOL)<br>-->
<!--        <br>-->
        
<!--        <strong>Special Guest:</strong><br>-->
<!--        <strong>Mr. Md. Imam Uddin Sheikh</strong>, General Manager (Production & Marketing)-->
<!--Bangladesh Oil, Gas and Mineral Corporation (Petrobangla)-->
<!--Petrocentre, 3 Kawran Bazar C/A, Dhaka.<br><br>-->
<!--        <div style="background: #f0f8ff; padding: 8px; border-radius: 4px; border-left: 3px solid #3498db;">-->
<!--            <strong>Audience:</strong> Energy / Production related technical persons among the ceramic industry-->
<!--        </div>-->
<!--      </td>-->
<!--    </tr>-->

<!--    <tr>-->
<!--      <td data-label="Date/Session">-->
<!--        <strong>Seminar-2<br>Day 3</strong><br>-->
<!--        <span style="font-size: 0.9em; opacity: 0.9;">Saturday, 29 Nov, 2025</span><br>-->
<!--        <div style="margin-top: 8px; border-top: 1px solid rgba(0,0,0,0.1); padding-top:8px;">-->
<!--            <strong>10:30 am - 1:00 pm</strong>-->
<!--        </div>-->
<!--      </td>-->

<!--      <td data-label="Topic">-->
<!--        Global Market Strategies: Challenges and Opportunities for Ceramic Products-->
<!--      </td>-->

<!--      <td data-label="Resource Person">-->
<!--        <div style="margin-bottom: 10px;">-->
<!--            <strong style="color:#d35400">Key Note Speaker</strong><br>-->
<!--            <strong>Dr. Aditi Shams</strong><br>-->
<!--           Associate Professor-->
<!--Department of International Business, University of Dhaka-->
<!--        </div>-->
<!--        <strong>Panelist</strong>-->
<!--        <ul style="margin: 5px 0 0 0; padding-left: 20px;">-->
<!--            <li><strong>Dr. Mohammad Monirul Islam</strong>, Associate Professor-->
<!--Department of International Business, University of Dhaka.</li>-->
<!--            <li><strong>Md. Shahnewaz</strong>, Consultant Ceramic Sector</li>-->
<!--            <li><strong>Mr. M. Mamunur Rashid</strong>, Chief Executive Officer (CEO)-->
<!--Artisan Ceramics Ltd.</li>-->
<!--        </ul>-->
<!--      </td>-->

<!--      <td data-label="Guests">-->
<!--        <strong>Session Chair:</strong><b>Mr. Farian Yusuf</b>-->
<!--Director, BCMEA &-->
<!--Managing Director-->
<!--Paragon Ceramic Ind. Ltd.<br><br>-->
<!--        <strong>Chief Guest:</strong><br>-->
<!--        <strong>Mr. Md. Abdul Gafur</strong>, Member (Joint Secretary)-->
<!--Trade Policy Division-->
<!--Bangladesh Trade and Tariff Commission (BTTC)<br><br>-->
<!--        <strong>Special Guests:</strong><br>-->
<!--        1. <strong>Ms. Baby Rani Karmakar</strong>, Director General-1 (Joint Secretary)-->
<!--Export Promotion Bureau, EPB<br>-->
<!--        2. <strong>Dr. Amir Ahmed</strong>, Associate Professor and Head -->
<!--Department of Real Estate-->
<!--Daffodil International University -->
<!--<br><br>-->
<!--        <div style="background: #f0f8ff; padding: 8px; border-radius: 4px; border-left: 3px solid #3498db;">-->
<!--            <strong>Audience:</strong> Branding, Marketing, Sales and HR Department among the Ceramic Industry.-->
<!--        </div>-->
<!--      </td>-->
<!--    </tr>-->

<!--    <tr>-->
<!--      <td data-label="Date/Session">-->
<!--        <strong>Seminar-3<br>Day 3</strong><br>-->
<!--        <span style="font-size: 0.9em; opacity: 0.9;">Saturday, 29 Nov, 2025</span><br>-->
<!--        <div style="margin-top: 8px; border-top: 1px solid rgba(0,0,0,0.1); padding-top:8px;">-->
<!--            <strong>2:30 pm - 5:00 pm</strong>-->
<!--        </div>-->
<!--      </td>-->

<!--      <td data-label="Topic">-->
<!--        Skills Development for Sustainable Growth in Ceramics Industry-->
<!--      </td>-->

<!--      <td data-label="Resource Person">-->
<!--        <div style="margin-bottom: 10px;">-->
<!--            <strong style="color:#d35400">Key Note Speaker</strong><br>-->
<!--            <strong>Mr. Hari Pada Das</strong><br>-->
<!--            TVET Institutional Strengthening Expert-->
<!--        </div>-->
<!--        <strong>Panelist</strong>-->
<!--        <ul style="margin: 5px 0 0 0; padding-left: 20px;">-->
<!--            <li><strong>Mr. Mina Masud Uzzaman</strong>, Member (Coordination and Assessment), Joint Secretary-->
<!--National Skills Development Authority</li>-->
<!--            <li><strong>Mr. A.N.M Tanjel Ahsan</strong>, Programme Officer, ILO</li>-->
<!--        </ul>-->
<!--      </td>-->

<!--      <td data-label="Guests">-->
<!--        <strong>Session Chair:</strong><b> Mr. Moynul Islam</b> President, BCMEA &-->
<!--Vice Chairman-->
<!--Monno Ceramic Ind. Ltd.<br><br>-->
<!--        <strong>Chief Guest:</strong><br>-->
<!--        <strong>Dr. Nazneen Kawshar Chowdhury</strong>, Executive Chairman (Secretary)-->
<!--National Skills Development Authority<br><br>-->
<!--        <strong>Special Guests:</strong><br>-->
<!--        1. <strong>Mr. Abul Khair Md. Akkas Ali</strong>, Director General (Additional Secretary)-->
<!--Directorate of Technical Education><br>-->

<!--2. <strong>Mr. Md. Shamshad Khalil</strong>Principal, Bangladesh Institute of Glass and Ceramics-->

<!--<br><br>-->
       
<!--        <div style="background: #f0f8ff; padding: 8px; border-radius: 4px; border-left: 3px solid #3498db;">-->
<!--            <strong>Audience:</strong> Every Interested person among -->
<!--the Ceramic Industry.-->

<!--        </div>-->
<!--      </td>-->
<!--    </tr>-->

<!--  </tbody>-->
<!--</table>-->
<!--</div>-->


                            
                            
                            
                            
                            
                        </div>
                    @endforelse
                </div>
            </div>
        </section>
    </main>
@endsection
@push('css')
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
@endpush
