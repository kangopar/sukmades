import ServiceController from './ServiceController'
import ServiceCategoryController from './ServiceCategoryController'
import CatalogController from './CatalogController'
import StandardController from './StandardController'
import InstrumentController from './InstrumentController'
import SurveyConfigurationController from './SurveyConfigurationController'
import DocumentController from './DocumentController'
import FeedbackCaseController from './FeedbackCaseController'
import FollowUpController from './FollowUpController'
import FaqController from './FaqController'
import VisitorStatsController from './VisitorStatsController'
const Master = {
    ServiceController: Object.assign(ServiceController, ServiceController),
ServiceCategoryController: Object.assign(ServiceCategoryController, ServiceCategoryController),
CatalogController: Object.assign(CatalogController, CatalogController),
StandardController: Object.assign(StandardController, StandardController),
InstrumentController: Object.assign(InstrumentController, InstrumentController),
SurveyConfigurationController: Object.assign(SurveyConfigurationController, SurveyConfigurationController),
DocumentController: Object.assign(DocumentController, DocumentController),
FeedbackCaseController: Object.assign(FeedbackCaseController, FeedbackCaseController),
FollowUpController: Object.assign(FollowUpController, FollowUpController),
FaqController: Object.assign(FaqController, FaqController),
VisitorStatsController: Object.assign(VisitorStatsController, VisitorStatsController),
}

export default Master