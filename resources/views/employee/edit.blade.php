@extends('layouts.app')

@section('content')
<div class="container">
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white d-flex justify-content-between align-items-center">
            <h5 class="mb-0">Edit Employee</h5>
            <a href="{{ route('employee.index') }}" class="btn btn-sm btn-light">← Back to List</a>
        </div>

        <div class="card-body">
            @if ($errors->any())
            <div class="alert alert-danger">
                <strong>There were some problems with your input:</strong>
                <ul class="mb-0 mt-2">
                    @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
            @endif

            <form action="{{ route('employee.update', $employee->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="mb-3">
                    <label for="name" class="form-label">Full Name <span class="text-danger">*</span></label>
                    <input type="text" name="name" class="form-control" required value="{{ old('name', $employee->name) }}">
                </div>
                <div class="mb-3">
                    <label for="mobile" class="form-label">Mobile No <span class="text-danger">*</span></label>
                    <input type="text" name="mobile" class="form-control" required value="{{ old('mobile', $employee->mobile) }}">
                </div>
                <div class="mb-3">
                    <label for="email" class="form-label">Email <span class="text-danger">*</span></label>
                    <input type="text" name="email" class="form-control" required value="{{ old('email', $employee->email) }}">
                </div>

                <div class="mb-3">
                    <label for="designation" class="form-label">Designation <span class="text-danger">*</span></label>
                    <input type="text" name="designation" class="form-control" required value="{{ old('designation', $employee->designation) }}">
                </div>
                <div class="mb-3">
                    <label for="salary" class="form-label">Salary <span class="text-danger">*</span></label>
                    <input type="text" name="salary" class="form-control" required value="{{ old('salary', $employee->salary) }}">
                </div>

                <div class="mb-3">
                    <label for="joining_date" class="form-label">Joining Date <span class="text-danger">*</span></label>
                    <input type="date" name="joining_date" class="form-control" required value="{{ old('joining_date', $employee->joining_date) }}">
                </div>
                <div class="mb-3">
                    <label for="dob" class="form-label">Date of Birth <span class="text-danger">*</span></label>
                    <input type="date" name="dob" class="form-control" required value="{{ old('dob', $employee->dob) }}">
                </div>

                <div class="mb-3">
                    <label for="department" class="form-label">Department <span class="text-danger">*</span></label>
                    <select name="department" class="form-control" required>
                        <option value="">-- Select Department --</option>
                        <option value="software" {{ old('department', $employee->department) == 'software' ? 'selected' : '' }}>Software / Development</option>
                        <option value="hr" {{ old('department', $employee->department) == 'hr' ? 'selected' : '' }}>Human Resources</option>
                        <option value="operations" {{ old('department', $employee->department) == 'operations' ? 'selected' : '' }}>Operations</option>
                        <option value="sales" {{ old('department', $employee->department) == 'sales' ? 'selected' : '' }}>Sales</option>
                        <option value="marketing" {{ old('department', $employee->department) == 'marketing' ? 'selected' : '' }}>Marketing</option>
                        <option value="accounts" {{ old('department', $employee->department) == 'accounts' ? 'selected' : '' }}>Accounts & Finance</option>
                        <option value="admin" {{ old('department', $employee->department) == 'admin' ? 'selected' : '' }}>Administration</option>
                        <option value="it-support" {{ old('department', $employee->department) == 'it-support' ? 'selected' : '' }}>IT Support</option>
                        <option value="qa" {{ old('department', $employee->department) == 'qa' ? 'selected' : '' }}>Quality Assurance</option>
                        <option value="technical-support" {{ old('department', $employee->department) == 'technical-support' ? 'selected' : '' }}>Technical Support</option>
                        <option value="management" {{ old('department', $employee->department) == 'management' ? 'selected' : '' }}>Management</option>
                        <option value="business-development" {{ old('department', $employee->department) == 'business-development' ? 'selected' : '' }}>Business Development</option>
                        <option value="customer-service" {{ old('department', $employee->department) == 'customer-service' ? 'selected' : '' }}>Customer Service</option>
                        <option value="legal" {{ old('department', $employee->department) == 'legal' ? 'selected' : '' }}>Legal & Compliance</option>
                        <option value="procurement" {{ old('department', $employee->department) == 'procurement' ? 'selected' : '' }}>Procurement</option>
                        <option value="logistics" {{ old('department', $employee->department) == 'logistics' ? 'selected' : '' }}>Logistics / Supply Chain</option>
                        <option value="rnd" {{ old('department', $employee->department) == 'rnd' ? 'selected' : '' }}>R&D</option>
                        <option value="design" {{ old('department', $employee->department) == 'design' ? 'selected' : '' }}>Design / UI-UX</option>
                        <option value="content" {{ old('department', $employee->department) == 'content' ? 'selected' : '' }}>Content / Copywriting</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="branch_id" class="form-label">Branch <span class="text-danger">*</span></label>
                    <select name="branch_id" class="form-control" required>
                        <option value="">-- Select Branch --</option>
                        @foreach($branches as $branch)
                            <option value="{{ $branch->id }}" {{ old('branch_id', $employee->branch_id) == $branch->id ? 'selected' : '' }}>
                                {{ $branch->name }} - {{ $branch->city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label for="uan" class="form-label">UAN No</label>
                    <input type="text" name="uan" class="form-control" value="{{ old('uan', $employee->uan) }}">
                </div>
                <div class="mb-3">
                    <label for="pf" class="form-label">PF No</label>
                    <input type="text" name="pf" class="form-control" value="{{ old('pf', $employee->pf) }}">
                </div>
                <div class="mb-3">
                    <label for="pan" class="form-label">Pan No <span class="text-danger">*</span></label>
                    <input type="text" name="pan" class="form-control" required value="{{ old('pan', $employee->pan) }}">
                </div>
                <div class="mb-3">
                    <label for="esic" class="form-label">ESIC No</label>
                    <input type="text" name="esic" class="form-control" value="{{ old('esic', $employee->esic) }}">
                </div>
                <div class="mb-3">
                    <label for="paddress" class="form-label">Permanent Address <span class="text-danger">*</span></label>
                    <input type="text" name="paddress" class="form-control" required value="{{ old('paddress', $employee->paddress) }}">
                </div>
                <div class="mb-3">
                    <label for="caddress" class="form-label">Current Address <span class="text-danger">*</span></label>
                    <input type="text" name="caddress" class="form-control" required value="{{ old('caddress', $employee->caddress) }}">
                </div>
              <div class="mb-3">
    <label for="bank_name" class="form-label">Bank Name <span class="text-danger">*</span></label>
    <select name="bank_name" class="form-control select2" required>
        <option value="">-- Select Bank --</option>
        
        <optgroup label="Public Sector Banks">
            <option value="State Bank of India" {{ old('bank_name', $employee->bank_name) == 'State Bank of India' ? 'selected' : '' }}>State Bank of India (SBI)</option>
            <option value="Bank of Baroda" {{ old('bank_name', $employee->bank_name) == 'Bank of Baroda' ? 'selected' : '' }}>Bank of Baroda</option>
            <option value="Bank of India" {{ old('bank_name', $employee->bank_name) == 'Bank of India' ? 'selected' : '' }}>Bank of India</option>
            <option value="Bank of Maharashtra" {{ old('bank_name', $employee->bank_name) == 'Bank of Maharashtra' ? 'selected' : '' }}>Bank of Maharashtra</option>
            <option value="Canara Bank" {{ old('bank_name', $employee->bank_name) == 'Canara Bank' ? 'selected' : '' }}>Canara Bank</option>
            <option value="Central Bank of India" {{ old('bank_name', $employee->bank_name) == 'Central Bank of India' ? 'selected' : '' }}>Central Bank of India</option>
            <option value="Indian Bank" {{ old('bank_name', $employee->bank_name) == 'Indian Bank' ? 'selected' : '' }}>Indian Bank</option>
            <option value="Indian Overseas Bank" {{ old('bank_name', $employee->bank_name) == 'Indian Overseas Bank' ? 'selected' : '' }}>Indian Overseas Bank</option>
            <option value="Punjab National Bank" {{ old('bank_name', $employee->bank_name) == 'Punjab National Bank' ? 'selected' : '' }}>Punjab National Bank (PNB)</option>
            <option value="Punjab & Sind Bank" {{ old('bank_name', $employee->bank_name) == 'Punjab & Sind Bank' ? 'selected' : '' }}>Punjab & Sind Bank</option>
            <option value="UCO Bank" {{ old('bank_name', $employee->bank_name) == 'UCO Bank' ? 'selected' : '' }}>UCO Bank</option>
            <option value="Union Bank of India" {{ old('bank_name', $employee->bank_name) == 'Union Bank of India' ? 'selected' : '' }}>Union Bank of India</option>
        </optgroup>

        <optgroup label="Private Sector Banks">
            <option value="Axis Bank" {{ old('bank_name', $employee->bank_name) == 'Axis Bank' ? 'selected' : '' }}>Axis Bank</option>
            <option value="Bandhan Bank" {{ old('bank_name', $employee->bank_name) == 'Bandhan Bank' ? 'selected' : '' }}>Bandhan Bank</option>
            <option value="City Union Bank" {{ old('bank_name', $employee->bank_name) == 'City Union Bank' ? 'selected' : '' }}>City Union Bank</option>
            <option value="CSB Bank" {{ old('bank_name', $employee->bank_name) == 'CSB Bank' ? 'selected' : '' }}>CSB Bank</option>
            <option value="DCB Bank" {{ old('bank_name', $employee->bank_name) == 'DCB Bank' ? 'selected' : '' }}>DCB Bank</option>
            <option value="Dhanlaxmi Bank" {{ old('bank_name', $employee->bank_name) == 'Dhanlaxmi Bank' ? 'selected' : '' }}>Dhanlaxmi Bank</option>
            <option value="Federal Bank" {{ old('bank_name', $employee->bank_name) == 'Federal Bank' ? 'selected' : '' }}>Federal Bank</option>
            <option value="HDFC Bank" {{ old('bank_name', $employee->bank_name) == 'HDFC Bank' ? 'selected' : '' }}>HDFC Bank</option>
            <option value="ICICI Bank" {{ old('bank_name', $employee->bank_name) == 'ICICI Bank' ? 'selected' : '' }}>ICICI Bank</option>
            <option value="IDBI Bank" {{ old('bank_name', $employee->bank_name) == 'IDBI Bank' ? 'selected' : '' }}>IDBI Bank</option>
            <option value="IDFC First Bank" {{ old('bank_name', $employee->bank_name) == 'IDFC First Bank' ? 'selected' : '' }}>IDFC First Bank</option>
            <option value="IndusInd Bank" {{ old('bank_name', $employee->bank_name) == 'IndusInd Bank' ? 'selected' : '' }}>IndusInd Bank</option>
            <option value="Jammu & Kashmir Bank" {{ old('bank_name', $employee->bank_name) == 'Jammu & Kashmir Bank' ? 'selected' : '' }}>Jammu & Kashmir Bank</option>
            <option value="Karnataka Bank" {{ old('bank_name', $employee->bank_name) == 'Karnataka Bank' ? 'selected' : '' }}>Karnataka Bank</option>
            <option value="Karur Vysya Bank" {{ old('bank_name', $employee->bank_name) == 'Karur Vysya Bank' ? 'selected' : '' }}>Karur Vysya Bank</option>
            <option value="Kotak Mahindra Bank" {{ old('bank_name', $employee->bank_name) == 'Kotak Mahindra Bank' ? 'selected' : '' }}>Kotak Mahindra Bank</option>
            <option value="Nainital Bank" {{ old('bank_name', $employee->bank_name) == 'Nainital Bank' ? 'selected' : '' }}>Nainital Bank</option>
            <option value="RBL Bank" {{ old('bank_name', $employee->bank_name) == 'RBL Bank' ? 'selected' : '' }}>RBL Bank</option>
            <option value="South Indian Bank" {{ old('bank_name', $employee->bank_name) == 'South Indian Bank' ? 'selected' : '' }}>South Indian Bank</option>
            <option value="Tamilnad Mercantile Bank" {{ old('bank_name', $employee->bank_name) == 'Tamilnad Mercantile Bank' ? 'selected' : '' }}>Tamilnad Mercantile Bank</option>
            <option value="Yes Bank" {{ old('bank_name', $employee->bank_name) == 'Yes Bank' ? 'selected' : '' }}>Yes Bank</option>
        </optgroup>

        <optgroup label="Small Finance & Payments Banks">
            <option value="AU Small Finance Bank" {{ old('bank_name', $employee->bank_name) == 'AU Small Finance Bank' ? 'selected' : '' }}>AU Small Finance Bank</option>
            <option value="Equitas Small Finance Bank" {{ old('bank_name', $employee->bank_name) == 'Equitas Small Finance Bank' ? 'selected' : '' }}>Equitas Small Finance Bank</option>
            <option value="Jana Small Finance Bank" {{ old('bank_name', $employee->bank_name) == 'Jana Small Finance Bank' ? 'selected' : '' }}>Jana Small Finance Bank</option>
            <option value="Airtel Payments Bank" {{ old('bank_name', $employee->bank_name) == 'Airtel Payments Bank' ? 'selected' : '' }}>Airtel Payments Bank</option>
            <option value="Paytm Payments Bank" {{ old('bank_name', $employee->bank_name) == 'Paytm Payments Bank' ? 'selected' : '' }}>Paytm Payments Bank</option>
            <option value="India Post Payments Bank" {{ old('bank_name', $employee->bank_name) == 'India Post Payments Bank' ? 'selected' : '' }}>India Post Payments Bank</option>
        </optgroup>
    </select>
</div>

                <div class="mb-3">
                    <label for="account_no" class="form-label">Account Number <span class="text-danger">*</span></label>
                    <input type="text" name="account_no" class="form-control" required value="{{ old('account_no', $employee->account_no) }}">
                </div>

                <div class="mb-3">
                    <label for="ifsc" class="form-label">IFSC Code <span class="text-danger">*</span></label>
                    <input type="text" name="ifsc" class="form-control" required value="{{ old('ifsc', $employee->ifsc) }}">
                </div>
                <div class="mb-3">
                    <label>Incentives</label>
                    <input type="number" step="0.01" name="incentives" class="form-control" value="{{ old('incentives', $employee->incentives ?? 0) }}">
                </div>

                <div class="mb-3">
                    <label>Bonus</label>
                    <input type="number" step="0.01" name="bonus" class="form-control" value="{{ old('bonus', $employee->bonus ?? 0) }}">
                </div>

                <div class="mb-3">
                    <label>City Allowance</label>
                    <input type="number" step="0.01" name="city_allowance" class="form-control" value="{{ old('city_allowance', $employee->city_allowance ?? 0) }}">
                </div>

                <div class="d-flex justify-content-end">
                    <button type="submit" class="btn btn-success me-2">Update Employee</button>
                    <a href="{{ route('employee.index') }}" class="btn btn-secondary">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
