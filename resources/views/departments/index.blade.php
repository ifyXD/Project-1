<x-layout>
    <section class="dashboard-content">
        <!-- Header Section -->
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px;">
            <div>
                <h1 style="margin: 0; font-size: 32px; font-weight: 700; color: #1a202c;">Departments Management</h1>
                <p style="margin: 8px 0 0 0; color: #718096; font-size: 14px;">Manage all departments and organizational structure</p>
            </div>
            <a href="{{ route('departments.create') }}" 
               style="display: inline-flex; align-items: center; gap: 8px; padding: 10px 20px; background-color: #0B5D3B; color: white; border-radius: 10px; text-decoration: none; font-weight: 600; transition: all 0.3s ease; border: none; cursor: pointer;"
               onmouseover="this.style.backgroundColor='#084c2e'; this.style.transform='translateY(-2px)';"
               onmouseout="this.style.backgroundColor='#0B5D3B'; this.style.transform='translateY(0)';">
                <i class="uil uil-plus" style="font-size: 20px;"></i> Add Department
            </a>
        </div>

        <!-- Success Message -->
        @if(session('success'))
            <div style="background-color: #d1f4e8; border-left: 5px solid #0B5D3B; padding: 16px; border-radius: 8px; margin-bottom: 24px; display: flex; justify-content: space-between; align-items: center;">
                <div style="display: flex; align-items: center; gap: 12px;">
                    <i class="uil uil-check-circle" style="font-size: 24px; color: #0B5D3B;"></i>
                    <span style="color: #0B5D3B; font-weight: 500;">{{ session('success') }}</span>
                </div>
                <button onclick="this.parentElement.style.display='none';" style="background: none; border: none; color: #0B5D3B; font-size: 20px; cursor: pointer;">×</button>
            </div>
        @endif

        <!-- Stats Cards -->
        <div class="card-container" style="display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px;">
            <!-- Total Departments Card -->
            <div style="background: linear-gradient(135deg, #2563eb 0%, #1e40af 100%); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25); display: flex; align-items: center; gap: 16px;">
                <div style="background-color: rgba(255, 255, 255, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="uil uil-building" style="font-size: 32px; color: white;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; opacity: 0.9; margin-bottom: 4px;">Total Departments</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $departments->total() ?? 0 }}</div>
                    <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">All departments in the system</div>
                </div>
            </div>

            <!-- Colleges Card -->
            <div style="background: linear-gradient(135deg, #f59e0b 0%, #d97706 100%); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(245, 158, 11, 0.25); display: flex; align-items: center; gap: 16px;">
                <div style="background-color: rgba(255, 255, 255, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="uil uil-graduation-cap" style="font-size: 32px; color: white;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; opacity: 0.9; margin-bottom: 4px;">Colleges</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $departments->where('department_type', 'College')->count() ?? 0 }}</div>
                    <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Total colleges</div>
                </div>
            </div>

            <!-- Sub-departments Card -->
            <div style="background: linear-gradient(135deg, #3b82f6 0%, #1d4ed8 100%); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(59, 130, 246, 0.25); display: flex; align-items: center; gap: 16px;">
                <div style="background-color: rgba(255, 255, 255, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="uil uil-users-alt" style="font-size: 32px; color: white;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; opacity: 0.9; margin-bottom: 4px;">Sub-departments</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $departments->whereNotNull('parent_id')->count() ?? 0 }}</div>
                    <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Total sub-departments</div>
                </div>
            </div>

            <!-- Offices Card -->
            <div style="background: linear-gradient(135deg, #ef4444 0%, #dc2626 100%); border-radius: 12px; padding: 24px; color: white; box-shadow: 0 4px 12px rgba(239, 68, 68, 0.25); display: flex; align-items: center; gap: 16px;">
                <div style="background-color: rgba(255, 255, 255, 0.2); width: 60px; height: 60px; border-radius: 12px; display: flex; align-items: center; justify-content: center; flex-shrink: 0;">
                    <i class="uil uil-building" style="font-size: 32px; color: white;"></i>
                </div>
                <div>
                    <div style="font-size: 13px; opacity: 0.9; margin-bottom: 4px;">Offices</div>
                    <div style="font-size: 32px; font-weight: 700;">{{ $departments->where('department_type', 'Office')->count() ?? 0 }}</div>
                    <div style="font-size: 12px; opacity: 0.8; margin-top: 4px;">Administrative offices</div>
                </div>
            </div>
        </div>

        <!-- Departments Table -->
        <div style="background: white; border-radius: 12px; box-shadow: 0 4px 12px rgba(0, 0, 0, 0.05); margin-top: 30px; overflow: hidden;">
            <div style="padding: 20px; border-bottom: 1px solid #e2e8f0; display: flex; justify-content: space-between; align-items: center;">
                <h3 style="margin: 0; font-size: 18px; font-weight: 600; color: #1a202c;">Department List</h3>
                <span style="color: #a0aec0; font-size: 14px;">{{ $departments->total() ?? 0 }} total</span>
            </div>

            @if($departments->count() > 0)
                <div style="overflow-x: auto;">
                    <table style="width: 100%; border-collapse: collapse;">
                        <thead style="background-color: #f7fafc; border-bottom: 2px solid #e2e8f0;">
                            <tr>
                                <th style="padding: 16px; text-align: left; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Code</th>
                                <th style="padding: 16px; text-align: left; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Department Name</th>
                                <th style="padding: 16px; text-align: left; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Type</th>
                                <th style="padding: 16px; text-align: left; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Head</th>
                                <th style="padding: 16px; text-align: left; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Email</th>
                                <th style="padding: 16px; text-align: left; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Parent</th>
                                <th style="padding: 16px; text-align: center; color: #4a5568; font-weight: 600; font-size: 13px; text-transform: uppercase; letter-spacing: 0.5px;">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($departments as $department)
                                <tr style="border-bottom: 1px solid #e2e8f0; transition: background-color 0.2s ease;"
                                    onmouseover="this.style.backgroundColor='#f7fafc';"
                                    onmouseout="this.style.backgroundColor='white';">
                                    <td style="padding: 16px; color: #2d3748; font-weight: 600; font-family: monospace;">
                                        <span style="background-color: #edf2f7; padding: 4px 8px; border-radius: 4px; font-size: 13px;">{{ $department->code }}</span>
                                    </td>
                                    <td style="padding: 16px; color: #2d3748; font-weight: 500;">{{ $department->department_name }}</td>
                                    <td style="padding: 16px;">
                                        @if($department->department_type === 'Department')
                                            <span style="background-color: #dbeafe; color: #1e40af; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">Department</span>
                                        @elseif($department->department_type === 'College')
                                            <span style="background-color: #fef3c7; color: #b45309; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">College</span>
                                        @elseif($department->department_type === 'Sub-department')
                                            <span style="background-color: #fed7aa; color: #9a3412; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">Sub-department</span>
                                        @else
                                            <span style="background-color: #fecaca; color: #991b1b; padding: 6px 12px; border-radius: 6px; font-size: 12px; font-weight: 600;">{{ $department->department_type }}</span>
                                        @endif
                                    </td>
                                    <td style="padding: 16px; color: #718096;">{{ $department->department_head ?? '—' }}</td>
                                    <td style="padding: 16px; color: #718096; font-size: 13px;">
                                        @if($department->email)
                                            <a href="mailto:{{ $department->email }}" style="color: #3182ce; text-decoration: none; cursor: pointer;">{{ $department->email }}</a>
                                        @else
                                            <span style="color: #cbd5e0;">—</span>
                                        @endif
                                    </td>
                                    <td style="padding: 16px; color: #718096;">
                                        @if($department->parent)
                                            <span style="color: #0B5D3B; font-weight: 500;">{{ $department->parent->department_name }}</span>
                                        @else
                                            <span style="color: #cbd5e0;">—</span>
                                        @endif
                                    </td>
                                    <td style="padding: 16px; text-align: center;">
                                        <div style="display: flex; gap: 8px; justify-content: center; align-items: center;">
                                            <a href="{{ route('departments.show', $department) }}" 
                                               title="View"
                                               style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background-color: #d1fae5; color: #047857; border-radius: 6px; text-decoration: none; transition: all 0.2s ease; border: none; cursor: pointer; font-size: 18px; font-weight: 500;"
                                               onmouseover="this.style.backgroundColor='#a7f3d0'; this.style.transform='scale(1.05)';"
                                               onmouseout="this.style.backgroundColor='#d1fae5'; this.style.transform='scale(1)';">
                                                <i class="uil uil-eye"></i>
                                            </a>
                                            <a href="{{ route('departments.edit', $department) }}" 
                                               title="Edit"
                                               style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background-color: #dbeafe; color: #1e40af; border-radius: 6px; text-decoration: none; transition: all 0.2s ease; border: none; cursor: pointer; font-size: 18px; font-weight: 500;"
                                               onmouseover="this.style.backgroundColor='#bfdbfe'; this.style.transform='scale(1.05)';"
                                               onmouseout="this.style.backgroundColor='#dbeafe'; this.style.transform='scale(1)';">
                                                <i class="uil uil-pen"></i>
                                            </a>
                                            <form action="{{ route('departments.destroy', $department) }}" method="POST" style="display: inline; margin: 0;">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" 
                                                        title="Delete"
                                                        onclick="return confirm('Are you sure you want to delete this department?');"
                                                        style="display: inline-flex; align-items: center; justify-content: center; width: 36px; height: 36px; background-color: #fee2e2; color: #991b1b; border-radius: 6px; text-decoration: none; transition: all 0.2s ease; border: none; cursor: pointer; font-size: 18px; padding: 0; font-weight: 500;"
                                                        onmouseover="this.style.backgroundColor='#fecaca'; this.style.transform='scale(1.05)';"
                                                        onmouseout="this.style.backgroundColor='#fee2e2'; this.style.transform='scale(1)';">
                                                    <i class="uil uil-trash-alt"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                <div style="padding: 20px; border-top: 1px solid #e2e8f0; display: flex; justify-content: center;">
                    {{ $departments->links() }}
                </div>
            @else
                <div style="padding: 60px 20px; text-align: center;">
                    <i class="uil uil-inbox" style="font-size: 64px; color: #cbd5e0; display: block; margin-bottom: 16px;"></i>
                    <h3 style="margin: 0 0 8px 0; color: #718096; font-size: 18px;">No departments found</h3>
                    <p style="margin: 0; color: #a0aec0; font-size: 14px; margin-bottom: 20px;">Get started by creating your first department.</p>
                    <a href="{{ route('departments.create') }}" 
                       style="display: inline-block; padding: 10px 20px; background-color: #0B5D3B; color: white; border-radius: 8px; text-decoration: none; font-weight: 600; transition: all 0.3s ease;"
                       onmouseover="this.style.backgroundColor='#084c2e';"
                       onmouseout="this.style.backgroundColor='#0B5D3B';">
                        <i class="uil uil-plus"></i> Create Department
                    </a>
                </div>
            @endif
        </div>
    </section>
</x-layout>
