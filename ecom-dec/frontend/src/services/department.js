import Request from '../http/request';

export default class DepartmentService {

  #url = window.backendHost + '/departments';
  async getAll(){
      return await Request.get(this.#url);
  }
  
  async getFiltered(filters){
      
      let filterArr = []
      if(filters.limit){
          filterArr.push("limit=" + filters.limit);
      }
      
      let queryString = (filterArr.length) ? ("?" + filterArr.join('&')) : "";
      return await Request.get(this.#url + queryString);
  }
}
