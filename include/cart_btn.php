<!-- Toast Notification Container (REQUIRED for showCartToast() to work) -->
<div id="toastContainer"></div>

<!-- Cart Button (separate) -->
<button type="button" class="btn btn-primary btn-primary-outline-0 btn-md-square cart-btn"
    data-bs-toggle="modal" data-bs-target="#cartModal"
    style="position:fixed; bottom: 30px; right: 30px; z-index: 99;">
    <i class="fa fa-shopping-cart"></i>
    <span id="cartCount" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
        0
    </span>
</button>

<div class="modal fade" id="cartModal" tabindex="-1">
    <div class="modal-dialog modal-fullscreen-md-down modal-xl modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg rounded-4">

            <!-- Header -->
            <div class="modal-header bg-stone-400 text-white">
                <h4 class="modal-title fw-bold">
                    <i class="fas fa-shopping-cart text-primary me-2"></i>
                    Checkout Order
                </h4>

                <button type="button" class="btn-close btn-close-blue" data-bs-dismiss="modal"></button>
            </div>

            <!-- Body -->
            <!-- Body -->
            <div class="modal-body bg-light">

                <div class="row g-3">

                    <!-- LEFT -->
                    <div class="col-12 col-lg-7">

                        <!-- Customer -->
                        <div class="card border-0 shadow-sm">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-user-circle me-2 text-primary"></i>
                                    Customer Information
                                </h5>
                            </div>

                            <div class="card-body">

                                <div class="row">

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Customer Name</label>
                                        <input type="text" id="customerName" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Phone Number</label>
                                        <input type="text" id="phoneNumber" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Email</label>
                                        <input type="email" id="email" class="form-control">
                                    </div>

                                    <div class="col-md-6 mb-3">
                                        <label class="form-label">Customer Type</label>
                                        <select id="customerType" class="form-select">
                                            <option value="Regular">Regular</option>
                                            <option value="VIP">VIP</option>
                                        </select>
                                    </div>

                                    <div class="col-12 mb-3">
                                        <label class="form-label">Address</label>
                                        <textarea id="address" class="form-control" rows="3"></textarea>
                                    </div>

                                    <!-- ORDER TYPE (NO DELIVERY) -->
                                    <div class="col-12 mb-3">
                                        <label class="form-label">Order Type</label>
                                        <select id="orderType" class="form-select">
                                            <option value="Dine In">Dine In</option>
                                            <option value="Take Away">Take Away</option>
                                        </select>
                                    </div>

                                </div>

                            </div>
                        </div>

                        <!-- CART ITEMS -->
                        <div class="card border-0 shadow-sm mt-3">
                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-utensils me-2 text-success"></i>
                                    Order Items
                                </h5>
                            </div>

                            <div class="card-body">
                                <div id="cartItems"></div>
                            </div>
                        </div>

                    </div>

                    <!-- RIGHT -->
                    <div class="col-12 col-lg-5">

                        <div class="card border-0 shadow-sm sticky-top">

                            <div class="card-header bg-white">
                                <h5 class="mb-0">
                                    <i class="fas fa-receipt text-primary me-2"></i>
                                    Order Summary
                                </h5>
                            </div>

                            <div class="card-body">

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Subtotal</span>
                                    <strong>$<span id="cartTotal">0.00</span></strong>
                                </div>

                                <div class="d-flex justify-content-between mb-2">
                                    <span>Tax (10%)</span>
                                    <strong>$<span id="cartTax">0.00</span></strong>
                                </div>

                                <hr>

                                <div class="d-flex justify-content-between mb-3">
                                    <h5>Total</h5>
                                    <h5 class="text-primary">
                                        $<span id="grandTotal">0.00</span>
                                    </h5>
                                </div>

                                <div id="paymentSection" class="card border-0 shadow-sm mt-3 d-none">

                                    <div class="card-header bg-white text-white">

                                        <h5 class="mb-0">
                                            <i class="fas fa-credit-card text-primary me-2"></i>
                                            Payment
                                        </h5>
                                    </div>

                                    <div class="card-body">

                                        <!-- hidden inputs -->
                                        <input type="hidden" name="OrderID" id="payOrderID">
                                        <input type="hidden" name="TotalAmount" id="payTotal">
                                        <input type="hidden" name="PaymentMethod" id="payMethodInput" value="Cash">
                                        <input type="hidden" name="AmountPaid" id="payAmountInput">

                                        <!-- PAYMENT TABS -->
                                        <div class="d-flex gap-2 mb-3 flex-wrap">
                                            <button type="button"
                                                class="pay-tab-btn active flex-fill btn btn-outline-primary btn-sm"
                                                onclick="switchPayTab('Cash', this)">
                                                <i class="fas fa-money-bill-wave"></i><br>Cash
                                            </button>
                                            <button type="button"
                                                class="pay-tab-btn flex-fill btn btn-outline-primary btn-sm"
                                                onclick="switchPayTab('KHQR', this)">
                                                <i class="fas fa-qrcode"></i><br>KHQR
                                            </button>
                                            <button type="button"
                                                class="pay-tab-btn flex-fill btn btn-outline-primary btn-sm"
                                                onclick="switchPayTab('BankTransfer', this)">
                                                <i class="fas fa-university"></i><br>Bank transfer
                                            </button>
                                            <button type="button"
                                                class="pay-tab-btn flex-fill btn btn-outline-primary btn-sm"
                                                onclick="switchPayTab('Card', this)">
                                                <i class="fas fa-credit-card"></i><br>Card
                                            </button>

                                        </div>

                                        <!-- CASH -->
                                        <div class="pay-panel" id="panel-Cash">
                                            <label class="form-label small">Cash Received</label>
                                            <input type="number" class="form-control mb-2" id="cashReceived"
                                                oninput="calcChange()">

                                            <div class="d-flex justify-content-between p-2 bg-light rounded">
                                                <span>Change</span>
                                                <strong id="changeAmt">$0.00</strong>
                                            </div>
                                        </div>

                                        <!-- KHQR -->
                                        <div class="pay-panel d-none" id="panel-KHQR">
                                            <div class="text-center">
                                                <img src="Images/QR-Code/QR_Code.png"
                                                    style="width:160px;height:160px;">
                                                <p class="small text-muted">Scan to pay</p>
                                                <strong id="qrAmountDisplay"></strong>
                                            </div>
                                        </div>

                                        <!-- BANK -->
                                        <div class="pay-panel d-none" id="panel-BankTransfer">
                                            <input class="form-control mb-2" value="ABA Bank" readonly>
                                            <input class="form-control mb-2" value="000 123 456 789" readonly>
                                            <div class="alert alert-info small">
                                                Transfer: <strong id="bankAmtDisplay"></strong>
                                            </div>
                                        </div>

                                        <!-- CARD -->
                                        <div class="pay-panel d-none" id="panel-Card">
                                            <input class="form-control mb-2" placeholder="Card Name">
                                            <input class="form-control mb-2" placeholder="Card Number">
                                        </div>

                                        <!-- ACTION -->
                                        <button class="btn btn-success w-100 mt-3">
                                            Confirm Payment
                                        </button>

                                    </div>
                                </div>

                                <!-- <button class="btn btn-success w-100 py-2" onclick="placeOrder()">
                                        <i class="fas fa-check-circle me-2"></i>
                                        Confirm Order
                                    </button> -->

                                <!-- ✅ OPEN PAYMENT MODAL -->
                                <button id="proceedBtn" class="btn btn-success w-100 py-2"
                                    onclick="showPaymentSection()">

                                    <i class="fas fa-credit-card me-2"></i>
                                    Proceed to Payment
                                </button>

                                <button class="btn btn-outline-secondary w-100 mt-2" data-bs-dismiss="modal">
                                    Continue Shopping
                                </button>

                            </div>

                        </div>

                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<button id="confirmBtn" class="btn btn-success w-100 mt-3 d-none" onclick="placeOrder()">
    <i class="fas fa-check-circle me-2"></i>
    Confirm Payment
</button>