<x-layout>
    <section class="dashboard-content">
        <!-- Header Section -->
        <div style="display: flex; justify-content: space-between; align-items: start; margin-bottom: 30px;">
            <div>
                <h1 style="margin: 0; font-size: 32px; font-weight: 700; color: #1a202c;">{{ $department->department_name }}</h1>
                <div style="display: flex; align-items: center; gap: 8px; margin-top: 12px;">
                    <span style="background-color: #edf2f7; padding: 4px 8px; border-radius: 4px; font-size: 13px; font-weight: 600; color: #2d3748; font-family: monospace;">{{ $department->code }}</span>
                    @if($department->department_type === 'College')
                        <span style="background-color: #bee3f8; color: #2c5282; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ $department->department_type }}</span>
                    @elseif($department->department_type === 'Department')
                        <span style="background-color: #feebc8; color: #7c2d12; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ $department->department_type }}</span>
                    @else
                        <span style="background-color: #fed7d7; color: #742a2a; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ $department->department_type }}</span>
                    @endif
                </div>
            </div>
            <div style="display: flex; gap: 8px;">
                <a href="{{ route('departments.edit', $department) }}" 
                   style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background-color: #f39c12; color: white; border-radius: 10px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;"
                   onmouseover="this.style.backgroundColor='#e67e22'; this.style.transform='translateY(-2px)';"
                   onmouseout="this.style.backgroundColor='#f39c12'; this.style.transform='translateY(0)';">
                    <i class="uil uil-pen"></i> Edit
                </a>
                <a href="{{ route('departments.index') }}" 
                   style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background-color: #95a5a6; color: white; border-radius: 10px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;"
                   onmouseover="this.style.backgroundColor='#7f8c8d'; this.style.transform='translateY(-2px)';"
                   onmouseout="this.style.backgroundColor='#95a5a6'; this.style.transform='translateY(0)';">
                    <i class="uil uil-arrow-left"></i> Back
                </a>
            </div>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div style="background-color: #c6f6d5; border-left: 4px solid #22543d; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="uil uil-check-circle" style="font-size: 24px; color: #22543d;"></i>
                    <span style="color: #22543d; font-weight: 500;">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.style.display='none';" style="background: none; border: none; color: #22543d; font-size: 20px; cursor: pointer;">×</button>
            </div>
        @endif

        <!-- Two Column Layout -->
        <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
            <!-- Main Content -->
            <div>
                <!-- Department Details Card -->
                <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); padding: 24px; margin-bottom: 24px;">
                    <h3 style="margin: 0 0 20px 0; font-size: 18px; font-weight: 600; color: #2d3748; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px;">
                        <i class="uil uil-info-circle" style="margin-right: 8px;"></i> Department Information
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Department Code</p>
                            <p style="margin: 0; font-size: 15px; font-weight: 500; color: #2d3748; font-family: monospace;">{{ $department->department_code }}</p>
                        </div>
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Code</p>
                            <p style="margin: 0; font-size: 15px; font-weight: 500; color: #2d3748; font-family: monospace;">{{ $department->code }}</p>
                        </div>
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Type</p>
                            <p style="margin: 0; font-size: 15px; font-weight: 500; color: #2d3748;">{{ $department->department_type }}</p>
                        </div>
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Parent Department</p>
                            @if($department->parent)
                                <a href="{{ route('departments.show', $department->parent) }}" style="color: #0B5D3B; font-weight: 500; text-decoration: none; cursor: pointer;">{{ $department->parent->department_name }}</a>
                            @else
                                <p style="margin: 0; font-size: 15px; color: #cbd5e0;">— (Top-level)</p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Contact Information Card -->
                <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); padding: 24px;">
                    <h3 style="margin: 0 0 20px 0; font-size: 18px; font-weight: 600; color: #2d3748; border-bottom: 2px solid #e2e8f0; padding-bottom: 12px;">
                        <i class="uil uil-phone" style="margin-right: 8px;"></i> Contact Information
                    </h3>
                    
                    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 24px;">
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Department Head</p>
                            <p style="margin: 0; font-size: 15px; color: #2d3748;">{{ $department->department_head ?? '—' }}</p>
                        </div>
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Email</p>
                            @if($department->email)
                                <a href="mailto:{{ $department->email }}" style="color: #3182ce; text-decoration: none; cursor: pointer; font-size: 14px;">{{ $department->email }}</a>
                            @else
                                <p style="margin: 0; font-size: 15px; color: #cbd5e0;">—</p>
                            @endif
                        </div>
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Contact Number</p>
                            <p style="margin: 0; font-size: 15px; color: #2d3748;">{{ $department->contact_number ?? '—' }}</p>
                        </div>
                        <div>
                            <p style="margin: 0 0 4px 0; font-size: 12px; font-weight: 600; color: #718096; text-transform: uppercase; letter-spacing: 0.5px;">Location</p>
                            <p style="margin: 0; font-size: 15px; color: #2d3748;">{{ $department->location ?? '—' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div>
                <!-- Sub-departments Card -->
                @if($children->count() > 0)
                    <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); padding: 24px; margin-bottom: 24px; border-left: 4px solid #0B5D3B;">
                        <h3 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #2d3748; display: flex; align-items: center; gap: 8px;">
                            <i class="uil uil-layers" style="color: #0B5D3B;"></i> Sub-departments
                        </h3>
                        <ul style="list-style: none; padding: 0; margin: 0;">
                            @foreach($children as $child)
                                <li style="margin-bottom: 8px;">
                                    <a href="{{ route('departments.show', $child) }}" 
                                       style="display: block; padding: 10px 12px; background-color: #f7fafc; border-radius: 6px; text-decoration: none; color: #2d3748; font-weight: 500; font-size: 13px; transition: all 0.2s ease; border-left: 3px solid transparent;"
                                       onmouseover="this.style.backgroundColor='#e6fffa'; this.style.borderLeftColor='#0B5D3B';"
                                       onmouseout="this.style.backgroundColor='#f7fafc'; this.style.borderLeftColor='transparent';">
                                        <span style="color: #718096;">{{ $child->department_name }}</span>
                                        <span style="display: block; color: #a0aec0; font-size: 11px; margin-top: 2px;">{{ $child->department_type }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @else
                    <div style="background: #f7fafc; border-radius: 12px; padding: 24px; border-left: 4px solid #cbd5e0; text-align: center; margin-bottom: 24px;">
                        <i class="uil uil-layers-off" style="font-size: 32px; color: #cbd5e0; display: block; margin-bottom: 12px;"></i>
                        <p style="margin: 0; color: #a0aec0; font-size: 13px;">No sub-departments yet</p>
                    </div>
                @endif

                <!-- Activity Card -->
                <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); padding: 24px;">
                    <h3 style="margin: 0 0 16px 0; font-size: 16px; font-weight: 600; color: #2d3748; display: flex; align-items: center; gap: 8px;">
                        <i class="uil uil-history" style="color: #667eea;"></i> Activity
                    </h3>
                    
                    <div style="space-y: 16px;">
                        <div style="padding-bottom: 12px; border-bottom: 1px solid #e2e8f0;">
                            <p style="margin: 0 0 4px 0; font-size: 11px; color: #a0aec0; text-transform: uppercase; letter-spacing: 0.5px;">Created</p>
                            <p style="margin: 0; font-size: 13px; color: #2d3748; font-weight: 500;">{{ $department->created_at->format('M d, Y') }}</p>
                            <p style="margin: 0; font-size: 11px; color: #cbd5e0;">{{ $department->created_at->format('H:i A') }}</p>
                        </div>
                        <div style="padding-top: 12px;">
                            <p style="margin: 0 0 4px 0; font-size: 11px; color: #a0aec0; text-transform: uppercase; letter-spacing: 0.5px;">Last Updated</p>
                            <p style="margin: 0; font-size: 13px; color: #2d3748; font-weight: 500;">{{ $department->updated_at->format('M d, Y') }}</p>
                            <p style="margin: 0; font-size: 11px; color: #cbd5e0;">{{ $department->updated_at->format('H:i A') }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
</x-layout>
