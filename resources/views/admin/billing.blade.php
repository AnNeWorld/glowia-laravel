@extends('admin.app')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Jost:wght@300;400;500;600&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<style>
*,*::before,*::after{box-sizing:border-box;margin:0;padding:0}
:root{
  --gold:#c9a84c;--gold2:#e2c27d;--gold3:#f5e9c8;
  --dark:#0f0c06;--dark2:#1a1508;--dark3:#2d2410;
  --cream:#fdfaf3;--cream2:#f7f2e6;
  --text:#1e1809;--muted:#7a6a40;--border:#e2d8be;
  --input-bg:#fff;--r:8px;
}
html{scroll-behavior:smooth}
body{font-family:'Jost',sans-serif;background:var(--cream);color:var(--text);min-height:100vh}

/* TOPBAR */
.topbar{background:#fff;border-bottom:1px solid var(--border);padding:0 1.5rem;height:54px;display:flex;align-items:center;justify-content:space-between;position:sticky;top:0;z-index:100}
.brand{display:flex;align-items:center;gap:0.75rem}
.gem{width:36px;height:36px;border:1.5px solid var(--gold);transform:rotate(45deg);display:flex;align-items:center;justify-content:center;flex-shrink:0}
.gem i{transform:rotate(-45deg);color:var(--gold);font-size:0.9rem}
.brand-name{font-family:'Cormorant Garamond',serif;font-size:1.1rem;font-weight:700;color:var(--text);line-height:1.2}
.brand-sub{font-size:0.58rem;color:var(--muted);letter-spacing:0.1em;text-transform:uppercase;margin-top:2px}
.crumb{display:flex;align-items:center;gap:0.45rem;font-size:0.76rem;color:var(--muted);margin-left:1.25rem}
.crumb i{color:var(--gold);font-size:0.85rem}
.crumb-active{color:var(--text);font-weight:500}
.crumb-sep{color:var(--border)}
.topbar-right{display:flex;align-items:center;gap:0.5rem}
.tbtn{display:flex;align-items:center;gap:0.4rem;padding:0.4rem 0.9rem;border-radius:7px;font-size:0.76rem;font-weight:500;font-family:'Jost',sans-serif;cursor:pointer;border:none;transition:.15s}
.btn-ol{background:transparent;border:1px solid var(--border);color:var(--muted)}
.btn-ol:hover{border-color:var(--gold);color:var(--text)}
.btn-g{background:var(--dark);color:var(--gold2);border:1px solid var(--gold)}
.btn-g:hover{background:var(--gold);color:var(--dark)}

/* PAGE */
.page{padding:1.5rem;max-width:1300px;margin:0 auto}
.form-grid{display:grid;grid-template-columns:1fr 290px;gap:1.25rem;align-items:start}
@media(max-width:960px){.form-grid{grid-template-columns:1fr}}

/* SECTION */
.sec{background:#fff;border:1px solid var(--border);border-radius:12px;overflow:hidden;margin-bottom:1rem}
.sec:last-child{margin-bottom:0}
.sec-head{display:flex;align-items:center;gap:0.7rem;padding:0.72rem 1.1rem;background:var(--cream2);border-bottom:1px solid var(--border)}
.sec-icon{width:28px;height:28px;background:var(--dark);border-radius:7px;display:flex;align-items:center;justify-content:center;color:var(--gold);font-size:0.72rem;flex-shrink:0}
.sec-title{font-family:'Cormorant Garamond',serif;font-size:0.95rem;font-weight:600;color:var(--text);flex:1}
.sec-badge{font-size:0.6rem;background:var(--dark3);color:var(--gold2);padding:1px 7px;border-radius:20px}
.sec-body{padding:1.1rem}

/* GRIDS */
.g1{display:grid;grid-template-columns:1fr;gap:.85rem}
.g2{display:grid;grid-template-columns:1fr 1fr;gap:.85rem}
.g3{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.85rem}
.g4{display:grid;grid-template-columns:repeat(4,1fr);gap:.85rem}
.mb{margin-bottom:.85rem}
.span2{grid-column:span 2}
.span3{grid-column:span 3}
.span4{grid-column:span 4}
@media(max-width:768px){.g3,.g4{grid-template-columns:1fr 1fr}}
@media(max-width:480px){.g2,.g3,.g4{grid-template-columns:1fr}.span2,.span3,.span4{grid-column:auto}}

/* FIELD */
.f{display:flex;flex-direction:column;gap:4px}
.f label{font-size:0.63rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted)}
.f label .r{color:var(--gold)}
.f input,.f select,.f textarea{width:100%;padding:.5rem .75rem;border:1px solid var(--border);border-radius:var(--r);background:var(--input-bg);font-family:'Jost',sans-serif;font-size:.82rem;color:var(--text);outline:none;transition:border-color .15s,box-shadow .15s}
.f input:focus,.f select:focus,.f textarea:focus{border-color:var(--gold);box-shadow:0 0 0 3px rgba(201,168,76,.1)}
.f input::placeholder{color:#c8bda0;font-size:.78rem}
.f select{cursor:pointer}
.f textarea{resize:vertical;min-height:64px}
.f input[readonly]{background:var(--cream2);color:var(--muted);cursor:default}
.suf-wrap{position:relative}
.suf-wrap input{padding-right:2.4rem}
.suf{position:absolute;right:.65rem;top:50%;transform:translateY(-50%);font-size:.68rem;font-weight:600;color:var(--gold);pointer-events:none}

/* DIVIDER LABEL */
.div-lbl{display:flex;align-items:center;gap:.65rem;margin:.5rem 0 .9rem;font-size:.65rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--muted)}
.div-lbl::before,.div-lbl::after{content:'';flex:1;height:1px;background:var(--border)}

/* PAYMENT CHIPS */
.pay-methods{display:flex;flex-wrap:wrap;gap:.35rem;margin-bottom:.65rem}
.pay-chip{padding:.25rem .65rem;border-radius:20px;border:1px solid var(--border);font-size:.68rem;font-weight:500;color:var(--muted);cursor:pointer;background:#fff;transition:.12s}
.pay-chip.on{border-color:var(--gold);background:var(--gold3);color:var(--dark)}

/* SIGNATURE */
.sig{border:1.5px dashed var(--border);border-radius:var(--r);height:54px;display:flex;align-items:center;justify-content:center;font-size:.72rem;color:var(--muted);gap:.4rem;cursor:pointer;transition:border-color .15s}
.sig:hover{border-color:var(--gold)}

/* RIGHT PANEL */
.right-panel{position:sticky;top:calc(54px + 1.5rem)}
.totals-card{background:var(--dark);border-radius:12px;overflow:hidden;margin-bottom:.85rem}
.tot-head{padding:.9rem 1.1rem .75rem;border-bottom:1px solid rgba(201,168,76,.15)}
.tot-title{font-family:'Cormorant Garamond',serif;font-size:1rem;color:#fff;font-weight:600}
.tot-inv{font-size:.65rem;color:rgba(255,255,255,.3);margin-top:2px}
.tot-body{padding:.9rem 1.1rem}
.t-row{display:flex;justify-content:space-between;align-items:center;padding:.38rem 0;border-bottom:1px solid rgba(201,168,76,.08);font-size:.78rem}
.t-row:last-child{border:none}
.tl{color:rgba(255,255,255,.45)}
.tv{color:#fff;font-weight:500}
.grand-row{padding:.65rem 0 0;margin-top:.5rem;border-top:1px solid var(--gold)!important;border-bottom:none}
.grand-row .tl{font-family:'Cormorant Garamond',serif;font-size:.95rem;font-weight:700;color:var(--gold2)}
.grand-row .tv{font-family:'Cormorant Garamond',serif;font-size:1.25rem;color:var(--gold2)}
.gst-split{display:grid;grid-template-columns:1fr 1fr 1fr;gap:.4rem;margin-top:.65rem;padding-top:.65rem;border-top:1px solid rgba(201,168,76,.1)}
.gst-box{background:rgba(201,168,76,.07);border:1px solid rgba(201,168,76,.15);border-radius:6px;padding:.45rem;text-align:center}
.gst-box label{font-size:.56rem;color:rgba(255,255,255,.3);letter-spacing:.06em;text-transform:uppercase;display:block;margin-bottom:2px}
.gst-box span{font-size:.8rem;color:var(--gold2);font-weight:500}
.sum-card{background:#fff;border:1px solid var(--border);border-radius:12px;padding:1rem 1.1rem;margin-bottom:.85rem}
.sum-title{font-size:.65rem;font-weight:600;text-transform:uppercase;letter-spacing:.06em;color:var(--muted);margin-bottom:.65rem}
.sum-row{display:flex;justify-content:space-between;font-size:.75rem;color:var(--muted);padding:.22rem 0}
.sum-row span:last-child{color:var(--text);font-weight:500}
.act-btns{display:flex;flex-direction:column;gap:.45rem}
.btn-main{width:100%;padding:.65rem;border-radius:8px;font-family:'Jost',sans-serif;font-size:.84rem;font-weight:500;cursor:pointer;border:none;display:flex;align-items:center;justify-content:center;gap:.45rem;transition:.15s}
.btn-primary{background:var(--dark);color:var(--gold2);border:1px solid var(--gold)}
.btn-primary:hover{background:var(--gold);color:var(--dark)}
.btn-secondary{background:transparent;color:var(--muted);border:1px solid var(--border)}
.btn-secondary:hover{border-color:var(--gold);color:var(--text)}

/* TOAST */
.toast{position:fixed;bottom:1.25rem;right:1.25rem;background:var(--dark);color:var(--gold2);padding:.65rem 1.25rem;border-radius:8px;font-size:.8rem;border:1px solid var(--gold);transform:translateY(80px);transition:transform .3s;z-index:999}
.toast.show{transform:translateY(0)}
</style>
</head>
<body>

<!-- TOPBAR -->

<div class="page">
<div class="form-grid">

<!-- ════ LEFT: FORM SECTIONS ════ -->
<div>

  <!-- 1. CUSTOMER -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-user"></i></div>
      <div class="sec-title">Customer Information</div>
      <span class="sec-badge">Required</span>
    </div>
    <div class="sec-body">
      <div class="g3 mb">
        <div class="f"><label>Customer Name <span class="r">*</span></label><input id="cName" type="text" placeholder="Full name"></div>
        <div class="f"><label>Mobile Number <span class="r">*</span></label><input type="tel" placeholder="10-digit mobile" maxlength="10"></div>
        <div class="f"><label>Email ID</label><input type="email" placeholder="customer@email.com"></div>
      </div>
      <div class="g4 mb">
        <div class="f"><label>GST Number</label><input type="text" placeholder="22AAAAA0000A1Z5" maxlength="15" style="text-transform:uppercase"></div>
        <div class="f"><label>PAN Number</label><input type="text" placeholder="ABCDE1234F" maxlength="10" style="text-transform:uppercase"></div>
        <div class="f"><label>Aadhar Number</label><input id="aadhar" type="text" placeholder="XXXX XXXX XXXX" maxlength="14"></div>
        <div class="f"><label>Customer Type</label>
          <select><option>Walk-in</option><option>Regular</option><option>VIP</option><option>Wholesale</option></select>
        </div>
      </div>
      <div class="g1">
        <div class="f"><label>Address</label><textarea placeholder="Full address with pincode..."></textarea></div>
      </div>
    </div>
  </div>

  <!-- 2. INVOICE DETAILS -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-file-invoice"></i></div>
      <div class="sec-title">Invoice Details</div>
    </div>
    <div class="sec-body">
      <div class="g4">
        <div class="f"><label>Invoice No <span class="r">*</span></label><input id="invNo" type="text" placeholder="INV-2025-0001"></div>
        <div class="f"><label>Invoice Date <span class="r">*</span></label><input id="invDate" type="date"></div>
        <div class="f"><label>Sales Executive</label><input type="text" placeholder="Executive name"></div>
        <div class="f"><label>Branch</label>
          <select><option>Main Store</option><option>Branch 1</option><option>Branch 2</option></select>
        </div>
      </div>
    </div>
  </div>

  <!-- 3. PRODUCT -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-gem"></i></div>
      <div class="sec-title">Product Details</div>
    </div>
    <div class="sec-body">
      <div class="g3 mb">
        <div class="f"><label>Category <span class="r">*</span></label>
          <select><option value="">Select category</option><option>Ring</option><option>Necklace</option><option>Bracelet</option><option>Earring</option><option>Pendant</option><option>Bangle</option><option>Chain</option><option>Mangalsutra</option><option>Other</option></select>
        </div>
        <div class="f"><label>Product Name <span class="r">*</span></label><input type="text" placeholder="e.g. Diamond Solitaire Ring"></div>
        <div class="f"><label>Quantity <span class="r">*</span></label><input id="qty" type="number" placeholder="1" value="1" min="1" oninput="calc()"></div>
      </div>
      <div class="g4 mb">
        <div class="f"><label>Design Code</label><input type="text" placeholder="DSN-001"></div>
        <div class="f"><label>HSN Code</label><input type="text" placeholder="7113"></div>
        <div class="f"><label>Barcode</label><input type="text" placeholder="Scan barcode"></div>
        <div class="f"><label>SKU Code</label><input type="text" placeholder="SKU-0001"></div>
      </div>
      <div class="g3">
        <div class="f"><label>Hallmark Number</label><input type="text" placeholder="HM-XXXXXX"></div>
        <div class="f"><label>Certificate No</label><input type="text" placeholder="GIA / IGI / BIS"></div>
        <div class="f"><label>Certificate Type</label>
          <select><option value="">Select</option><option>GIA</option><option>IGI</option><option>BIS</option><option>SGL</option><option>Other</option></select>
        </div>
      </div>
    </div>
  </div>

  <!-- 4. METAL -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-ring"></i></div>
      <div class="sec-title">Metal Details</div>
    </div>
    <div class="sec-body">
      <div class="g4 mb">
        <div class="f"><label>Metal Type</label>
          <select><option value="">Select</option><option>Yellow Gold</option><option>White Gold</option><option>Rose Gold</option><option>Platinum</option><option>Silver</option></select>
        </div>
        <div class="f"><label>Purity</label>
          <select><option value="">Select</option><option>24KT (999)</option><option>22KT (916)</option><option>18KT (750)</option><option>14KT (585)</option><option>925 Silver</option><option>950 Platinum</option></select>
        </div>
        <div class="f suf-wrap"><label>Gross Weight</label><input type="number" placeholder="0.000" step="0.001"><span class="suf">g</span></div>
        <div class="f suf-wrap"><label>Net Weight</label><input type="number" placeholder="0.000" step="0.001"><span class="suf">g</span></div>
      </div>
      <div class="g4">
        <div class="f suf-wrap"><label>Wastage %</label><input type="number" placeholder="0.00" step="0.01"><span class="suf">%</span></div>
        <div class="f suf-wrap"><label>Gold Rate</label><input id="goldRate" type="number" placeholder="0" oninput="calc()"><span class="suf">₹/g</span></div>
        <div class="f suf-wrap"><label>Silver Rate</label><input type="number" placeholder="0"><span class="suf">₹/g</span></div>
        <div class="f suf-wrap"><label>Platinum Rate</label><input type="number" placeholder="0"><span class="suf">₹/g</span></div>
      </div>
    </div>
  </div>

  <!-- 5. STONE -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-star"></i></div>
      <div class="sec-title">Diamond & Stone Details</div>
    </div>
    <div class="sec-body">
      <div class="div-lbl">Diamond</div>
      <div class="g4 mb">
        <div class="f"><label>Diamond Shape</label>
          <select><option value="">Select</option><option>Round</option><option>Princess</option><option>Oval</option><option>Emerald</option><option>Pear</option><option>Other</option></select>
        </div>
        <div class="f suf-wrap"><label>Carat</label><input type="number" placeholder="0.00" step="0.01"><span class="suf">ct</span></div>
        <div class="f"><label>Clarity</label>
          <select><option value="">Select</option><option>FL</option><option>IF</option><option>VVS1</option><option>VVS2</option><option>VS1</option><option>VS2</option><option>SI1</option><option>SI2</option></select>
        </div>
        <div class="f suf-wrap"><label>Price / Carat</label><input id="dPPC" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
      </div>
      <div class="div-lbl">Other Stones</div>
      <div class="g4">
        <div class="f"><label>Stone Type</label>
          <select><option value="">Select</option><option>Ruby</option><option>Emerald</option><option>Sapphire</option><option>Pearl</option><option>Coral</option><option>Amethyst</option><option>Topaz</option><option>Other</option></select>
        </div>
        <div class="f suf-wrap"><label>Stone Weight</label><input type="number" placeholder="0.000" step="0.001"><span class="suf">ct</span></div>
        <div class="f suf-wrap"><label>Stone Charges</label><input id="stoneC" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
        <div class="f"><label>Stone Quality</label>
          <select><option value="">Select</option><option>Premium</option><option>Standard</option><option>Budget</option></select>
        </div>
      </div>
    </div>
  </div>

  <!-- 6. CHARGES -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-coins"></i></div>
      <div class="sec-title">Making & Other Charges</div>
    </div>
    <div class="sec-body">
      <div class="g4 mb">
        <div class="f suf-wrap"><label>Making Charges</label><input id="making" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Labour Charges</label><input id="labour" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Polishing</label><input id="polish" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Hallmark Charges</label><input id="hallmark" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
      </div>
      <div class="g4">
        <div class="f suf-wrap"><label>Rate per Item</label><input id="rate" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Discount</label><input id="disc" type="number" placeholder="0" oninput="calc()"><span class="suf">₹</span></div>
        <div class="f"><label>Coupon Code</label><input type="text" placeholder="Enter coupon"></div>
        <div class="f"><label>Discount Reason</label><input type="text" placeholder="e.g. Festival offer"></div>
      </div>
    </div>
  </div>

  <!-- 7. GST -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-percent"></i></div>
      <div class="sec-title">GST & Tax Details</div>
    </div>
    <div class="sec-body">
      <div class="g4">
        <div class="f"><label>GST Rate</label>
          <select id="gstPct" onchange="calc()">
            <option value="0">0%</option>
            <option value="1.5">1.5% — Gold</option>
            <option value="3" selected>3% — Jewellery</option>
            <option value="5">5%</option>
            <option value="12">12%</option>
            <option value="18">18%</option>
          </select>
        </div>
        <div class="f suf-wrap"><label>CGST (Auto)</label><input id="cgst" type="number" readonly placeholder="0.00"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>SGST (Auto)</label><input id="sgst" type="number" readonly placeholder="0.00"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>IGST</label><input type="number" readonly placeholder="—"><span class="suf">₹</span></div>
      </div>
    </div>
  </div>

  <!-- 8. PAYMENT -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-credit-card"></i></div>
      <div class="sec-title">Payment Details</div>
    </div>
    <div class="sec-body">
      <div style="margin-bottom:.9rem">
        <label style="font-size:.63rem;font-weight:600;text-transform:uppercase;letter-spacing:.05em;color:var(--muted);display:block;margin-bottom:.45rem">Payment Method</label>
        <div class="pay-methods">
          <div class="pay-chip on" onclick="payClick(this)">Cash</div>
          <div class="pay-chip" onclick="payClick(this)">Card</div>
          <div class="pay-chip" onclick="payClick(this)">UPI</div>
          <div class="pay-chip" onclick="payClick(this)">Bank Transfer</div>
          <div class="pay-chip" onclick="payClick(this)">Cheque</div>
          <div class="pay-chip" onclick="payClick(this)">EMI</div>
          <div class="pay-chip" onclick="payClick(this)">Mixed</div>
        </div>
      </div>
      <div class="g4 mb">
        <div class="f suf-wrap"><label>Cash Amount</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Card Amount</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>UPI Amount</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Bank Amount</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
      </div>
      <div class="g4 mb">
        <div class="f suf-wrap"><label>Advance Paid</label><input id="advance" type="number" placeholder="0" oninput="calcDue()"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Paid Amount</label><input id="paid" type="number" placeholder="0" oninput="calcDue()"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Balance Due</label><input id="due" type="number" readonly placeholder="Auto"><span class="suf">₹</span></div>
        <div class="f"><label>Payment Status</label>
          <select><option>Pending</option><option>Partial</option><option>Paid</option></select>
        </div>
      </div>
      <div class="div-lbl">EMI Details</div>
      <div class="g4">
        <div class="f"><label>EMI Available</label><select><option>No</option><option>Yes</option></select></div>
        <div class="f suf-wrap"><label>Down Payment</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Monthly EMI</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
        <div class="f"><label>Duration</label>
          <select><option value="">Select</option><option>3 Months</option><option>6 Months</option><option>12 Months</option><option>18 Months</option><option>24 Months</option></select>
        </div>
      </div>
    </div>
  </div>

  <!-- 9. EXCHANGE & LOYALTY -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-exchange-alt"></i></div>
      <div class="sec-title">Old Gold Exchange & Loyalty</div>
    </div>
    <div class="sec-body">
      <div class="g4 mb">
        <div class="f suf-wrap"><label>Old Gold Weight</label><input type="number" placeholder="0.000" step="0.001"><span class="suf">g</span></div>
        <div class="f"><label>Old Gold Purity</label><input type="text" placeholder="22KT"></div>
        <div class="f suf-wrap"><label>Old Gold Value</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
        <div class="f suf-wrap"><label>Exchange Bonus</label><input type="number" placeholder="0"><span class="suf">₹</span></div>
      </div>
      <div class="g4">
        <div class="f"><label>Loyalty Card No</label><input type="text" placeholder="LC-XXXXX"></div>
        <div class="f"><label>Points Balance</label><input type="number" placeholder="0" readonly></div>
        <div class="f"><label>Points Redeemed</label><input type="number" placeholder="0"></div>
        <div class="f"><label>Points Earned</label><input type="number" placeholder="0"></div>
      </div>
    </div>
  </div>

  <!-- 10. AUTHORISATION -->
  <div class="sec">
    <div class="sec-head">
      <div class="sec-icon"><i class="fas fa-clipboard-check"></i></div>
      <div class="sec-title">Order Summary & Authorisation</div>
    </div>
    <div class="sec-body">
      <div class="g4 mb">
        <div class="f"><label>Order Status</label>
          <select><option>Pending</option><option>Processing</option><option>Ready</option><option>Delivered</option><option>Cancelled</option></select>
        </div>
        <div class="f"><label>Delivery Date</label><input type="date"></div>
        <div class="f"><label>Staff ID</label><input type="text" placeholder="EMP-001"></div>
        <div class="f"><label>Manager Code</label><input type="text" placeholder="MGR-XXXX"></div>
      </div>
      <div class="g4 mb">
        <div class="f"><label>Security Tag ID</label><input type="text" placeholder="TAG-XXXXX"></div>
        <div class="f"><label>Locker Reference</label><input type="text" placeholder="LKR-XXXX"></div>
        <div class="f span2"><label>Additional Notes</label><input type="text" placeholder="Special instructions, customization details..."></div>
      </div>
      <div class="g2" style="margin-top:.5rem">
        <div class="f"><label>Customer Signature</label>
          <div class="sig" onclick="toast('Signature pad — coming soon')">
            <i class="fas fa-signature" style="color:var(--gold)"></i> Tap to sign
          </div>
        </div>
        <div class="f"><label>Authorized Signature</label>
          <div class="sig" onclick="toast('Signature pad — coming soon')">
            <i class="fas fa-stamp" style="color:var(--gold)"></i> Tap to sign
          </div>
        </div>
      </div>
    </div>
  </div>

</div>
<!-- END LEFT -->

<!-- ════ RIGHT PANEL ════ -->
<div class="right-panel">

  <div class="totals-card">
    <div class="tot-head">
      <div class="tot-title">Invoice Summary</div>
      <div class="tot-inv" id="invLabel">Invoice #—</div>
    </div>
    <div class="tot-body">
      <div class="t-row"><span class="tl">Subtotal</span><span class="tv" id="tSub">₹0.00</span></div>
      <div class="t-row"><span class="tl">Making & Labour</span><span class="tv" id="tMaking">₹0.00</span></div>
      <div class="t-row"><span class="tl">Stone Charges</span><span class="tv" id="tStone">₹0.00</span></div>
      <div class="t-row"><span class="tl">Discount</span><span class="tv" id="tDisc" style="color:#d97c5a">- ₹0.00</span></div>
      <div class="t-row"><span class="tl">GST (<span id="gstLbl">3%</span>)</span><span class="tv" id="tTax">₹0.00</span></div>
      <div class="t-row grand-row"><span class="tl">Grand Total</span><span class="tv" id="tGrand">₹0.00</span></div>
      <div class="gst-split">
        <div class="gst-box"><label>CGST</label><span id="sCGST">₹0.00</span></div>
        <div class="gst-box"><label>SGST</label><span id="sSGST">₹0.00</span></div>
        <div class="gst-box"><label>IGST</label><span id="sIGST">—</span></div>
      </div>
    </div>
  </div>

  <div class="sum-card">
    <div class="sum-title">Quick Details</div>
    <div class="sum-row"><span>Customer</span><span id="sCust">—</span></div>
    <div class="sum-row"><span>Invoice No</span><span id="sInv">—</span></div>
    <div class="sum-row"><span>Date</span><span id="sDate">—</span></div>
    <div class="sum-row"><span>Balance Due</span><span id="sDue" style="color:var(--gold)">₹0.00</span></div>
  </div>

  <div class="act-btns">
    <button class="btn-main btn-primary" onclick="generateInvoice()"><i class="fas fa-gem"></i> Generate Invoice</button>
    <button class="btn-main btn-secondary" onclick="toast('Print preview ready')"><i class="fas fa-print"></i> Print Preview</button>
    <button class="btn-main btn-secondary" onclick="toast('Sent via WhatsApp ✓')"><i class="fab fa-whatsapp"></i> Send on WhatsApp</button>
    <button class="btn-main btn-secondary" onclick="clearForm()"><i class="fas fa-redo"></i> Clear Form</button>
  </div>

</div>

</div>
</div>

<div class="toast" id="toastEl"></div>

<script>
const $ = id => document.getElementById(id);
const fv = id => parseFloat($(id)?.value) || 0;

function calc() {
  const qty    = fv('qty') || 1;
  const rate   = fv('rate');
  const making = fv('making') + fv('labour') + fv('polish') + fv('hallmark');
  const stone  = fv('stoneC');
  const disc   = fv('disc');
  const sub    = (rate * qty) + making + stone;
  const afterD = Math.max(0, sub - disc);
  const gp     = parseFloat($('gstPct').value) || 0;
  const tax    = afterD * gp / 100;
  const half   = tax / 2;
  const grand  = afterD + tax;

  $('tSub').textContent    = '₹' + sub.toFixed(2);
  $('tMaking').textContent = '₹' + making.toFixed(2);
  $('tStone').textContent  = '₹' + stone.toFixed(2);
  $('tDisc').textContent   = '- ₹' + disc.toFixed(2);
  $('tTax').textContent    = '₹' + tax.toFixed(2);
  $('tGrand').textContent  = '₹' + grand.toFixed(2);
  $('gstLbl').textContent  = gp + '%';
  $('cgst').value = half.toFixed(2);
  $('sgst').value = half.toFixed(2);
  $('sCGST').textContent = '₹' + half.toFixed(2);
  $('sSGST').textContent = '₹' + half.toFixed(2);
  calcDue(grand);
}

function calcDue(grand) {
  const g = grand !== undefined ? grand
    : parseFloat($('tGrand').textContent.replace('₹', '')) || 0;
  const paid = fv('paid') + fv('advance');
  const due  = Math.max(0, g - paid);
  $('due').value = due.toFixed(2);
  $('sDue').textContent = '₹' + due.toFixed(2);
}

function updateSummary() {
  $('sCust').textContent = $('cName').value || '—';
  $('sInv').textContent  = $('invNo').value || '—';
  $('invLabel').textContent = $('invNo').value ? 'Invoice #' + $('invNo').value : 'Invoice #—';
  const d = $('invDate').value;
  $('sDate').textContent = d ? new Date(d).toLocaleDateString('en-IN') : '—';
}

['cName', 'invNo', 'invDate'].forEach(id => $(id).addEventListener('input', updateSummary));

$('aadhar').addEventListener('input', function() {
  let v = this.value.replace(/\D/g, '').substring(0, 12);
  this.value = v.replace(/(\d{4})(\d{0,4})(\d{0,4})/, (_, a, b, c) => [a, b, c].filter(Boolean).join(' '));
});

function payClick(el) {
  el.closest('.pay-methods').querySelectorAll('.pay-chip').forEach(c => c.classList.remove('on'));
  el.classList.add('on');
}

function generateInvoice() {
  const name = $('cName').value.trim();
  if (!name) { toast('Customer ka naam daalo ⚠'); $('cName').focus(); return; }
  toast('✓ Invoice generate ho gaya!');
}

function clearForm() {
  document.querySelectorAll('input:not([readonly]), textarea').forEach(el => el.value = '');
  document.querySelectorAll('select').forEach(el => el.selectedIndex = 0);
  $('invDate').value = new Date().toISOString().split('T')[0];
  $('qty').value = 1;
  calc(); updateSummary();
  toast('Form clear ho gaya');
}

let toastT;
function toast(msg) {
  const el = $('toastEl');
  el.textContent = msg;
  el.classList.add('show');
  clearTimeout(toastT);
  toastT = setTimeout(() => el.classList.remove('show'), 2800);
}

// Init
$('invDate').value = new Date().toISOString().split('T')[0];
updateSummary();
calc();
</script>
@endsection