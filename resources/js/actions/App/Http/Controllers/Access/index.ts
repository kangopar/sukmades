import DashboardController from './DashboardController'
import ReportController from './ReportController'
import TerritoryController from './TerritoryController'
import UserAccessController from './UserAccessController'
import RoleMatrixController from './RoleMatrixController'
import AccessAuditController from './AccessAuditController'
import ReviewController from './ReviewController'
import ExportController from './ExportController'
import IdentityController from './IdentityController'
const Access = {
    DashboardController: Object.assign(DashboardController, DashboardController),
ReportController: Object.assign(ReportController, ReportController),
TerritoryController: Object.assign(TerritoryController, TerritoryController),
UserAccessController: Object.assign(UserAccessController, UserAccessController),
RoleMatrixController: Object.assign(RoleMatrixController, RoleMatrixController),
AccessAuditController: Object.assign(AccessAuditController, AccessAuditController),
ReviewController: Object.assign(ReviewController, ReviewController),
ExportController: Object.assign(ExportController, ExportController),
IdentityController: Object.assign(IdentityController, IdentityController),
}

export default Access