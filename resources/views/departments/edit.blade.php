<x-layout>
    <section class="dashboard-content">
        <!-- Header -->
        <div style="margin-bottom: 30px;">
            <h1 style="margin: 0; font-size: 32px; font-weight: 700; color: #1a202c;">Edit Department</h1>
            <p style="margin: 8px 0 0 0; color: #718096; font-size: 14px;">Update department information</p>
        </div>

        <!-- Form Container -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); padding: 30px; max-width: 800px;">
            <form action="{{ route('departments.update', $department) }}" method="POST">
                @csrf
                @method('PUT')

                <!-- Department Code -->
                <div style="margin-bottom: 24px;">
                    <label for="department_code" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                        Department Code <span style="color: #e53e3e;">*</span>
                    </label>
                    <input type="text" id="department_code" name="department_code" value="{{ old('department_code', $department->department_code) }}" 
                        placeholder="e.g., CS, ENG"
                        style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box; @error('department_code') border-color: #e53e3e; @enderror"
                        onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';"
                        required>
                    @error('department_code')
                        <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Code -->
                <div style="margin-bottom: 24px;">
                    <label for="code" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                        Code <span style="color: #e53e3e;">*</span>
                    </label>
                    <input type="text" id="code" name="code" value="{{ old('code', $department->code) }}" 
                        placeholder="e.g., 001, 002"
                        style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box; @error('code') border-color: #e53e3e; @enderror"
                        onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';"
                        required>
                    @error('code')
                        <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Name -->
                <div style="margin-bottom: 24px;">
                    <label for="department_name" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                        Department Name <span style="color: #e53e3e;">*</span>
                    </label>
                    <input type="text" id="department_name" name="department_name" value="{{ old('department_name', $department->department_name) }}" 
                        placeholder="e.g., Computer Science"
                        style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box; @error('department_name') border-color: #e53e3e; @enderror"
                        onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';"
                        required>
                    @error('department_name')
                        <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Type -->
                <div style="margin-bottom: 24px;">
                    <label for="department_type" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                        Department Type <span style="color: #e53e3e;">*</span>
                    </label>
                    <select id="department_type" name="department_type" 
                        style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box; cursor: pointer; @error('department_type') border-color: #e53e3e; @enderror"
                        onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';"
                        required>
                        <option value="">-- Select a type --</option>
                        <option value="College" {{ old('department_type', $department->department_type) === 'College' ? 'selected' : '' }}>College</option>
                        <option value="Department" {{ old('department_type', $department->department_type) === 'Department' ? 'selected' : '' }}>Department</option>
                        <option value="Office" {{ old('department_type', $department->department_type) === 'Office' ? 'selected' : '' }}>Office</option>
                    </select>
                    @error('department_type')
                        <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Parent Department -->
                <div style="margin-bottom: 24px;">
                    <label for="parent_id" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                        Parent Department <span style="color: #cbd5e0;">(Optional)</span>
                    </label>
                    <select id="parent_id" name="parent_id" 
                        style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box; cursor: pointer;"
                        onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                        onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                        <option value="">-- None (Top-level) --</option>
                        @foreach($parentDepartments as $parent)
                            <option value="{{ $parent->id }}" {{ old('parent_id', $department->parent_id) === (string)$parent->id ? 'selected' : '' }}>
                                {{ $parent->department_name }}
                            </option>
                        @endforeach
                    </select>
                    @error('parent_id')
                        <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Head & Email (2 columns) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div>
                        <label for="department_head" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                            Department Head <span style="color: #cbd5e0;">(Optional)</span>
                        </label>
                        <input type="text" id="department_head" name="department_head" value="{{ old('department_head', $department->department_head) }}" 
                            placeholder="e.g., Dr. John Smith"
                            style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                        @error('department_head')
                            <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="email" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                            Email <span style="color: #cbd5e0;">(Optional)</span>
                        </label>
                        <input type="email" id="email" name="email" value="{{ old('email', $department->email) }}" 
                            placeholder="e.g., cs@university.edu"
                            style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                        @error('email')
                            <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Contact Number & Location (2 columns) -->
                <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-bottom: 24px;">
                    <div>
                        <label for="contact_number" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                            Contact Number <span style="color: #cbd5e0;">(Optional)</span>
                        </label>
                        <input type="text" id="contact_number" name="contact_number" value="{{ old('contact_number', $department->contact_number) }}" 
                            placeholder="e.g., +1-234-567-8900"
                            style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                        @error('contact_number')
                            <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                        @enderror
                    </div>
                    <div>
                        <label for="location" style="display: block; font-weight: 600; color: #2d3748; margin-bottom: 8px; font-size: 14px;">
                            Location <span style="color: #cbd5e0;">(Optional)</span>
                        </label>
                        <input type="text" id="location" name="location" value="{{ old('location', $department->location) }}" 
                            placeholder="e.g., Building A - Room 101"
                            style="width: 100%; padding: 12px 14px; border: 2px solid #e2e8f0; border-radius: 8px; font-size: 14px; transition: all 0.3s ease; box-sizing: border-box;"
                            onfocus="this.style.borderColor='#0B5D3B'; this.style.boxShadow='0 0 0 3px rgba(11, 93, 59, 0.1)';"
                            onblur="this.style.borderColor='#e2e8f0'; this.style.boxShadow='none';">
                        @error('location')
                            <p style="color: #e53e3e; font-size: 13px; margin-top: 6px; margin-bottom: 0;">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Form Actions -->
                <div style="display: flex; gap: 12px; padding-top: 24px; border-top: 1px solid #e2e8f0;">
                    <button type="submit" 
                        style="padding: 12px 24px; background-color: #0B5D3B; color: white; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; cursor: pointer; transition: all 0.3s ease;"
                        onmouseover="this.style.backgroundColor='#084c2e'; this.style.transform='translateY(-2px)';"
                        onmouseout="this.style.backgroundColor='#0B5D3B'; this.style.transform='translateY(0)';">
                        <i class="uil uil-check" style="margin-right: 6px;"></i> Update Department
                    </button>
                    <a href="{{ route('departments.show', $department) }}" 
                       style="display: inline-flex; align-items: center; padding: 12px 24px; background-color: #e2e8f0; color: #2d3748; border: none; border-radius: 8px; font-weight: 600; font-size: 14px; text-decoration: none; cursor: pointer; transition: all 0.3s ease;"
                       onmouseover="this.style.backgroundColor='#cbd5e0';"
                       onmouseout="this.style.backgroundColor='#e2e8f0';">
                        <i class="uil uil-times" style="margin-right: 6px;"></i> Cancel
                    </a>
                </div>
            </form>
        </div>
    </section>
</x-layout>
