import Survey from './Survey'
import Public from './Public'
import DemoTerritoryOptionsController from './DemoTerritoryOptionsController'
import DemoInstrumentPreviewController from './DemoInstrumentPreviewController'
import Access from './Access'
import Master from './Master'
import Settings from './Settings'
const Controllers = {
    Survey: Object.assign(Survey, Survey),
Public: Object.assign(Public, Public),
DemoTerritoryOptionsController: Object.assign(DemoTerritoryOptionsController, DemoTerritoryOptionsController),
DemoInstrumentPreviewController: Object.assign(DemoInstrumentPreviewController, DemoInstrumentPreviewController),
Access: Object.assign(Access, Access),
Master: Object.assign(Master, Master),
Settings: Object.assign(Settings, Settings),
}

export default Controllers