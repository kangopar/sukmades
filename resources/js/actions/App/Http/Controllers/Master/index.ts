import ServiceController from './ServiceController'
import ServiceCategoryController from './ServiceCategoryController'
import CatalogController from './CatalogController'
import StandardController from './StandardController'
import InstrumentController from './InstrumentController'
import SurveyConfigurationController from './SurveyConfigurationController'
import DocumentController from './DocumentController'
import FollowUpController from './FollowUpController'
const Master = {
    ServiceController: Object.assign(ServiceController, ServiceController),
ServiceCategoryController: Object.assign(ServiceCategoryController, ServiceCategoryController),
CatalogController: Object.assign(CatalogController, CatalogController),
StandardController: Object.assign(StandardController, StandardController),
InstrumentController: Object.assign(InstrumentController, InstrumentController),
SurveyConfigurationController: Object.assign(SurveyConfigurationController, SurveyConfigurationController),
DocumentController: Object.assign(DocumentController, DocumentController),
FollowUpController: Object.assign(FollowUpController, FollowUpController),
}

export default Master