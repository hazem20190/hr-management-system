  <style>

  </style>

  <div class="left-side-menu">

      <div class="slimscroll-menu" id="slimscroll">
          <div id="sidebar-menu">
              <ul class="metismenu" id="side-menu">

                  <li class="menu-title">{{ translate('MASTER') }}</li>

                  <li>
                      <a href="javascript:void(0);">
                          <i class="icon-user"></i>
                          <span>{{ translate('employee_master') }}</span>
                          <span class="menu-arrow"></span>
                      </a>

                      <ul class="nav-second-level" aria-expanded="false">
                          <li>
                              <a href="{{ route('employee_master.employee.list') }}" class="nav_link">
                                  {{ translate('Employees') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('employee_master.shift.list') }}" class="nav_link">
                                  {{ translate('Shifts') }}
                              </a>
                          </li>
                      </ul>
                  </li>


                  <li>
                      <a href="javascript:void(0);">
                          <i class="fas fa-calendar-check"></i>
                          <span>{{ translate('Attendance') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">
                          <li>
                              <a href="{{ route('attendance.attendance_record.list') }}" class="nav_link">
                                  {{ translate('Attendance Record') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('attendance.timesheet.list') }}" class="nav_link">
                                  {{ translate('Timesheet') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('attendance.biometric.list') }}" class="nav_link">
                                  {{ translate('Biometric') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('attendance.regularization.list') }}" class="nav_link">
                                  {{ translate('Regularization') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('attendance.policy.list') }}" class="nav_link">
                                  {{ translate('Policy') }}
                              </a>
                          </li>
                      </ul>
                  </li>


                  <li>
                      <a href="javascript:void(0);">
                          <i class="fas fa-calendar-minus"></i>
                          <span>{{ translate('Leave Management') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">
                          <li>
                              <a href="{{ route('leave.type.list') }}" class="nav_link">
                                  {{ translate('Leave Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('leave.policy.list') }}" class="nav_link">
                                  {{ translate('Leave Policy') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('leave.application.list') }}" class="nav_link">
                                  {{ translate('Leave Application') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('leave.balance.list') }}" class="nav_link">
                                  {{ translate('Leave Balance') }}
                              </a>
                          </li>

                      </ul>
                  </li>


                  <li>
                      <a href="javascript:void(0);">
                          <i class="fas fa-chart-line"></i>
                          <span>{{ translate('Performance Management') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">
                          <li>
                              <a href="{{ route('performance.employee_review.list') }}" class="nav_link">
                                  {{ translate('Employee Review') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('performance.indicator_category.list') }}" class="nav_link">
                                  {{ translate('Indicator Category') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('performance.indicator.list') }}" class="nav_link">
                                  {{ translate('Indicator') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('performance.goal_type.list') }}" class="nav_link">
                                  {{ translate('Goal Type') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('performance.goal.list') }}" class="nav_link">
                                  {{ translate('Goal') }}
                              </a>
                          </li>
                          <li>
                              <a href="{{ route('performance.review_cycle.list') }}" class="nav_link">
                                  {{ translate('Review Cycle') }}
                              </a>
                          </li>
                      </ul>
                  </li>

                  <li>
                      <a href="javascript:void(0);">
                          <i class="fas fa-sitemap"></i>
                          <span>{{ translate('Organization Structure') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">

                          <li>
                              <a href="{{ route('employee_master.branch.list') }}" class="nav_link">
                                  {{ translate('Branch') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('employee_master.department.list') }}" class="nav_link">
                                  {{ translate('Department') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('employee_master.designation.list') }}" class="nav_link">
                                  {{ translate('Designation') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('organization_structure.award_type.list') }}" class="nav_link">
                                  {{ translate('Award Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('organization_structure.document_type.list') }}" class="nav_link">
                                  {{ translate('Document Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('organization_structure.holiday.list') }}" class="nav_link">
                                  {{ translate('Holiday') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('organization_structure.announcement.list') }}" class="nav_link">
                                  {{ translate('Announcement') }}
                              </a>
                          </li>

                      </ul>
                  </li>

                  <li>
                      <a href="javascript:void(0);">
                          <i class="fas fa-users-cog"></i>
                          <span>{{ translate('Employee Lifecycle') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">

                          <li>
                              <a href="{{ route('EmployeeLifecycle.award.list') }}" class="nav_link">
                                  {{ translate('Award') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.promotion.list') }}" class="nav_link">
                                  {{ translate('Promotion') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.transfer.list') }}" class="nav_link">
                                  {{ translate('Transfer') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.warning.list') }}" class="nav_link">
                                  {{ translate('Warning') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.resignation.list') }}" class="nav_link">
                                  {{ translate('Resignation') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.termination.list') }}" class="nav_link">
                                  {{ translate('Termination') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.trip.list') }}" class="nav_link">
                                  {{ translate('Trip') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('EmployeeLifecycle.complaint.list') }}" class="nav_link">
                                  {{ translate('Complaint') }}
                              </a>
                          </li>

                      </ul>
                  </li>


                  <li>
                      <a href="javascript:void(0);">
                          <i class="mdi mdi-account-plus-outline"></i>
                          <span>{{ translate('Recruitment') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">

                          <li>
                              <a href="{{ route('recruitment.job_category.list') }}" class="nav_link">
                                  {{ translate('Job Category') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.job_type.list') }}" class="nav_link">
                                  {{ translate('Job Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.job_location.list') }}" class="nav_link">
                                  {{ translate('Job Location') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.question.list') }}" class="nav_link">
                                  {{ translate('Question') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.job_posting.list') }}" class="nav_link">
                                  {{ translate('Job Posting') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.candidate_source.list') }}" class="nav_link">
                                  {{ translate('Candidate Source') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.candidate.list') }}" class="nav_link">
                                  {{ translate('Candidate') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.candidate_assessment.list') }}" class="nav_link">
                                  {{ translate('Candidate Assessment') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.interview_type.list') }}" class="nav_link">
                                  {{ translate('Interview Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.interview_round.list') }}" class="nav_link">
                                  {{ translate('Interview Round') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.interview.list') }}" class="nav_link">
                                  {{ translate('Interview') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.interview_feedback.list') }}" class="nav_link">
                                  {{ translate('Interview Feedback') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.onboarding_checklist.list') }}" class="nav_link">
                                  {{ translate('Onboarding Checklist') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.checklist_item.list') }}" class="nav_link">
                                  {{ translate('Checklist Item') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('recruitment.candidate_onboarding.list') }}" class="nav_link">
                                  {{ translate('Candidate Onboarding') }}
                              </a>
                          </li>

                      </ul>
                  </li>


                  <li>
                      <a href="javascript:void(0);">
                          <i class="mdi mdi-school-outline"></i>
                          <span>{{ translate('Training') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">

                          <li>
                              <a href="{{ route('training.training_type.list') }}" class="nav_link">
                                  {{ translate('Training Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('training.training_program.list') }}" class="nav_link">
                                  {{ translate('Training Program') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('training.training_assessment.list') }}" class="nav_link">
                                  {{ translate('Training Assessment') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('training.training_session.list') }}" class="nav_link">
                                  {{ translate('Training Session') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('training.employee_training.list') }}" class="nav_link">
                                  {{ translate('Employee Training') }}
                              </a>
                          </li>

                      </ul>
                  </li>


                  <li>
                      <a href="javascript:void(0);">
                          <i class="mdi mdi-cash-multiple"></i>
                          <span>{{ translate('Payroll') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">

                          <li>
                              <a href="{{ route('payroll.payslip.list') }}" class="nav_link">
                                  {{ translate('Payslip') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('payroll.payroll_detail.list') }}" class="nav_link">
                                  {{ translate('Payroll Detail') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('payroll.payroll_run.list') }}" class="nav_link">
                                  {{ translate('Payroll Run') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('payroll.employee_salary.list') }}" class="nav_link">
                                  {{ translate('Employee Salary') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('payroll.salary_component.list') }}" class="nav_link">
                                  {{ translate('Salary Component') }}
                              </a>
                          </li>

                      </ul>
                  </li>

                  <li>
                      <a href="javascript:void(0);">
                          <i class="mdi mdi-laptop"></i>
                          <span>{{ translate('Asset') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                      <ul class="nav-second-level" aria-expanded="false">
                          <li>
                              <a href="{{ route('asset.asset_type.list') }}" class="nav_link">
                                  {{ translate('Asset Type') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('asset.asset.list') }}" class="nav_link">
                                  {{ translate('Asset') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('asset.asset_detail.list') }}" class="nav_link">
                                  {{ translate('Asset Detail') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('asset.depreciation.list') }}" class="nav_link">
                                  {{ translate('Asset Depreciation') }}
                              </a>
                          </li>

                          <li>
                              <a href="{{ route('asset.dashboard.list') }}" class="nav_link">
                                  {{ translate('Dashboard') }}
                              </a>
                          </li>

                      </ul>
                  </li>

                  <li class="menu-title mt-2">{{ translate('Settings') }}</li>

                  <li>
                      <a href="{{ route('settings.general.menu') }}" title="{{ translate('Settings') }}">
                          <i class="icon-settings"></i>
                          <span>{{ translate('Settings') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>
                  <li>
                      <a href="{{ route('user_roles.menu') }}" title="{{ translate('Users & Roles') }}">
                          <i class="icon-people"></i>
                          <span>{{ translate('Users & Roles') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>



                  <li>
                      <a href="{{ route('system_setup.menu') }}" title="{{ translate('system_setup') }}">
                          <i class="fas fa-industry"></i>
                          <span>{{ translate('System Setup') }}</span>
                          <span class="menu-arrow"></span>
                      </a>
                  </li>

                  <li>&nbsp;</li>
                  <li>&nbsp;</li>
                  <li>&nbsp;</li>
                  <li>&nbsp;</li>
              </ul>
          </div>
          <div class="clearfix"></div>
      </div>
  </div>
  <script type="text/javascript">
      function ChangeApprovalLink(link) {
          if (link == 'Voucher') {
              $('.Voucher-un').show();
              $('.Ledger-un').hide();
          } else {
              $('.Voucher-un').hide();
              $('.Ledger-un').show();
          }
      }
      $(document).ready(function() {
          if ($('#approval-process-select').length) {
              setTimeout(() => $('#approval-process-select').trigger('change'), 1000);
          }
      })
  </script>
